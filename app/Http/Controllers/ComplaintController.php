<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\ComplaintHistory;
use App\Models\ComplaintMedia;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ComplaintController extends Controller
{
    /**
     * Memastikan pengguna yang mengakses adalah mahasiswa.
     */
    private function ensureStudent(Request $request): void
    {
        abort_unless(
            $request->user()->role === 'mahasiswa',
            403,
            'Akses hanya diperbolehkan untuk mahasiswa.'
        );
    }

    /**
     * Memastikan laporan merupakan milik mahasiswa yang sedang login.
     */
    private function ensureOwner(Request $request, Complaint $complaint): void
    {
        abort_unless(
            $complaint->user_id == $request->user()->id,
            403,
            'Kamu tidak memiliki akses ke laporan ini.'
        );
    }

    /**
     * Memastikan laporan masih dapat diubah atau dihapus.
     */
    private function ensurePending(Complaint $complaint): void
    {
        abort_unless(
            $complaint->status === 'menunggu_verifikasi',
            403,
            'Laporan yang sudah diverifikasi tidak dapat diubah atau dihapus.'
        );
    }

    /**
     * Menampilkan daftar laporan milik mahasiswa.
     */
    public function index(Request $request)
    {
        $this->ensureStudent($request);

        $complaints = Complaint::with(['category', 'location'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('complaints.index', compact('complaints'));
    }

    /**
     * Menampilkan formulir pembuatan laporan.
     */
    public function create(Request $request)
    {
        $this->ensureStudent($request);

        $categories = Category::all();
        $locations = Location::all();

        return view('complaints.create', compact(
            'categories',
            'locations'
        ));
    }

    /**
     * Menyimpan laporan baru.
     */
    public function store(Request $request)
    {
        $this->ensureStudent($request);

        $validated = $request->validate([
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],
            'location_id' => [
                'required',
                'integer',
                'exists:locations,id',
            ],
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'required',
                'string',
            ],
            'location_detail' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        $complaint = DB::transaction(function () use (
            $validated,
            $request
        ) {
            // Membuat kode laporan yang unik.
            do {
                $complaintCode = 'LPK-' .
                    now()->format('Ymd') . '-' .
                    Str::upper(Str::random(6));
            } while (
                Complaint::where(
                    'complaint_code',
                    $complaintCode
                )->exists()
            );

            $complaint = new Complaint();

            $complaint->complaint_code = $complaintCode;
            $complaint->user_id = $request->user()->id;
            $complaint->category_id = $validated['category_id'];
            $complaint->location_id = $validated['location_id'];
            $complaint->title = $validated['title'];
            $complaint->description = $validated['description'];
            $complaint->location_detail = $validated['location_detail'] ?? null;
            $complaint->assigned_to_user_id = null;
            $complaint->status = 'menunggu_verifikasi';
            $complaint->priority = null;

            $complaint->save();

            // Mencatat status awal laporan.
            $history = new ComplaintHistory();

            $history->complaint_id = $complaint->id;
            $history->changed_by_user_id = $request->user()->id;
            $history->old_status = null;
            $history->new_status = 'menunggu_verifikasi';
            $history->note = 'Laporan berhasil dibuat.';
            $history->created_at = now();

            $history->save();

            return $complaint;
        });

        return redirect()
            ->route('complaints.show', $complaint->id)
            ->with('success', 'Laporan berhasil dibuat.');
    }

    /**
     * Menampilkan detail laporan.
     */
    public function show(Request $request, Complaint $complaint)
    {
        $this->ensureStudent($request);
        $this->ensureOwner($request, $complaint);

        $complaint->load(['category', 'location']);

        $media = ComplaintMedia::where(
            'complaint_id',
            $complaint->id
        )->get();

        $histories = ComplaintHistory::where(
            'complaint_id',
            $complaint->id
        )->orderBy('created_at')->get();

        return view('complaints.show', compact(
            'complaint',
            'media',
            'histories'
        ));
    }

    /**
     * Menampilkan formulir edit laporan.
     */
    public function edit(Request $request, Complaint $complaint)
    {
        $this->ensureStudent($request);
        $this->ensureOwner($request, $complaint);
        $this->ensurePending($complaint);

        $categories = Category::all();
        $locations = Location::all();

        return view('complaints.edit', compact(
            'complaint',
            'categories',
            'locations'
        ));
    }

    /**
     * Memperbarui laporan.
     */
    public function update(
        Request $request,
        Complaint $complaint
    ) {
        $this->ensureStudent($request);
        $this->ensureOwner($request, $complaint);
        $this->ensurePending($complaint);

        $validated = $request->validate([
            'category_id' => [
                'required',
                'integer',
                'exists:categories,id',
            ],
            'location_id' => [
                'required',
                'integer',
                'exists:locations,id',
            ],
            'title' => [
                'required',
                'string',
                'max:150',
            ],
            'description' => [
                'required',
                'string',
            ],
            'location_detail' => [
                'nullable',
                'string',
                'max:150',
            ],
        ]);

        $complaint->category_id = $validated['category_id'];
        $complaint->location_id = $validated['location_id'];
        $complaint->title = $validated['title'];
        $complaint->description = $validated['description'];
        $complaint->location_detail = $validated['location_detail'] ?? null;

        $complaint->save();

        return redirect()
            ->route('complaints.show', $complaint->id)
            ->with('success', 'Laporan berhasil diperbarui.');
    }
}