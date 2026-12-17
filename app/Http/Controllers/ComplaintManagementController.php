<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\ComplaintHistory;
use App\Models\ComplaintMedia;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ComplaintManagementController extends Controller
{
    /**
     * Memastikan pengguna adalah petugas atau admin.
     */
    private function ensureStaff(Request $request): void
    {
        abort_unless(
            in_array($request->user()->role, ['petugas', 'admin'], true),
            403,
            'Kamu tidak memiliki akses ke halaman ini.'
        );
    }

    /**
     * Memastikan petugas hanya mengakses laporan yang ditugaskan kepadanya.
     */
    private function ensureCanAccessComplaint(
        Request $request,
        Complaint $complaint
    ): void {
        $user = $request->user();

        if ($user->role === 'petugas') {
            abort_unless(
                $complaint->assigned_to_user_id == $user->id,
                403,
                'Laporan ini tidak ditugaskan kepadamu.'
            );
        }
    }

    /**
     * Memastikan pengguna adalah admin.
     */
    private function ensureAdmin(Request $request): void
    {
        abort_unless(
            $request->user()->role === 'admin',
            403,
            'Fitur ini hanya dapat diakses oleh admin.'
        );
    }

    /**
     * Menampilkan daftar pengaduan.
     */
    public function index(Request $request)
    {
        $this->ensureStaff($request);

        $validated = $request->validate([
            'status' => [
                'nullable',
                'in:menunggu_verifikasi,diproses,selesai,ditolak',
            ],
            'priority' => [
                'nullable',
                'in:rendah,sedang,tinggi',
            ],
            'search' => [
                'nullable',
                'string',
                'max:100',
            ],
        ]);

        $query = Complaint::with(['category', 'location']);

        // Petugas hanya melihat laporan yang ditugaskan kepadanya.
        if ($request->user()->role === 'petugas') {
            $query->where(
                'assigned_to_user_id',
                $request->user()->id
            );
        }

        // Filter berdasarkan status.
        if (!empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        // Filter berdasarkan prioritas.
        if (!empty($validated['priority'])) {
            $query->where('priority', $validated['priority']);
        }

        // Pencarian berdasarkan kode atau judul laporan.
        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($search) {
                $q->where('complaint_code', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%");
            });
        }

        $complaints = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'complaint_management.index',
            compact('complaints')
        );
    }

    /**
     * Menampilkan detail pengaduan.
     */
    public function show(
        Request $request,
        Complaint $complaint
    ) {
        $this->ensureStaff($request);
        $this->ensureCanAccessComplaint($request, $complaint);

        $complaint->load(['category', 'location']);

        $reporter = User::find($complaint->user_id);

        $assignedStaff = $complaint->assigned_to_user_id
            ? User::find($complaint->assigned_to_user_id)
            : null;

        $media = ComplaintMedia::where(
            'complaint_id',
            $complaint->id
        )->get();

        $histories = ComplaintHistory::where(
            'complaint_id',
            $complaint->id
        )->orderBy('created_at')->get();

        $staffUsers = User::where('role', 'petugas')
            ->orderBy('name')
            ->get();

        return view(
            'complaint_management.show',
            compact(
                'complaint',
                'reporter',
                'assignedStaff',
                'media',
                'histories',
                'staffUsers'
            )
        );
    }

    /**
     * Memperbarui status pengaduan.
     */
    public function updateStatus(
        Request $request,
        Complaint $complaint
    ) {
        $this->ensureStaff($request);
        $this->ensureCanAccessComplaint($request, $complaint);

        $validated = $request->validate([
            'status' => [
                'required',
                'in:menunggu_verifikasi,diproses,selesai,ditolak',
            ],
            'note' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        DB::transaction(function () use (
            $complaint,
            $validated,
            $request
        ) {
            $oldStatus = $complaint->status;
            $newStatus = $validated['status'];

            if ($oldStatus === $newStatus) {
                return;
            }

            $complaint->status = $newStatus;
            $complaint->save();

            // Mencatat perubahan status ke riwayat pengaduan.
            $history = new ComplaintHistory();

            $history->complaint_id = $complaint->id;
            $history->changed_by_user_id = $request->user()->id;
            $history->old_status = $oldStatus;
            $history->new_status = $newStatus;
            $history->note = $validated['note'] ?? null;
            $history->created_at = now();

            $history->save();
        });

        return redirect()
            ->route('complaint-management.show', $complaint->id)
            ->with('success', 'Status laporan berhasil diperbarui.');
    }

    /**
     * Menugaskan atau mengubah petugas penanggung jawab.
     * Hanya dapat dilakukan oleh admin.
     */
    public function assign(
        Request $request,
        Complaint $complaint
    ) {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'assigned_to_user_id' => [
                'nullable',
                'integer',
                'exists:users,id',
            ],
        ]);

        $staffId = $validated['assigned_to_user_id'] ?? null;

        // Pastikan pengguna yang dipilih benar-benar petugas.
        if ($staffId !== null) {
            $isStaff = User::whereKey($staffId)
                ->where('role', 'petugas')
                ->exists();

            if (!$isStaff) {
                return back()->withErrors([
                    'assigned_to_user_id' =>
                        'Pengguna yang dipilih bukan petugas.',
                ]);
            }
        }

        $complaint->assigned_to_user_id = $staffId;
        $complaint->save();

        return redirect()
            ->route('complaint-management.show', $complaint->id)
            ->with('success', 'Penugasan petugas berhasil diperbarui.');
    }

    /**
     * Memperbarui prioritas pengaduan.
     */
    public function updatePriority(
        Request $request,
        Complaint $complaint
    ) {
        $this->ensureStaff($request);
        $this->ensureCanAccessComplaint($request, $complaint);

        $validated = $request->validate([
            'priority' => [
                'required',
                'in:rendah,sedang,tinggi',
            ],
        ]);

        $complaint->priority = $validated['priority'];
        $complaint->save();

        return redirect()
            ->route('complaint-management.show', $complaint->id)
            ->with('success', 'Prioritas laporan berhasil diperbarui.');
    }
}
