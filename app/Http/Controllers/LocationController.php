<?php

namespace App\Http\Controllers;

use App\Models\BuildingArea;
use App\Models\Complaint;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    /**
     * Memastikan pengguna yang mengakses adalah admin.
     */
    private function ensureAdmin(Request $request): void
    {
        abort_unless(
            $request->user()->role === 'admin',
            403,
            'Fitur ini hanya dapat diakses oleh admin.'
        );
    }

    // =====================================================
    // MANAJEMEN LOKASI SPESIFIK
    // =====================================================

    /**
     * Menampilkan daftar lokasi.
     */
    public function index(Request $request)
    {
        $this->ensureAdmin($request);

        $locations = Location::with('buildingArea')
            ->orderBy('name')
            ->paginate(10);

        return view('locations.index', compact('locations'));
    }

    /**
     * Menampilkan formulir tambah lokasi.
     */
    public function create(Request $request)
    {
        $this->ensureAdmin($request);

        $buildingAreas = BuildingArea::orderBy('name')->get();

        return view(
            'locations.create',
            compact('buildingAreas')
        );
    }

    /**
     * Menyimpan lokasi baru.
     */
    public function store(Request $request)
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'building_area_id' => [
                'required',
                'integer',
                'exists:buildings_areas,id',
            ],
            'name' => [
                'required',
                'string',
                'max:100',
            ],
            'description' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        $location = new Location();

        $location->building_area_id = $validated['building_area_id'];
        $location->name = $validated['name'];
        $location->description = $validated['description'] ?? null;

        $location->save();

        return redirect()
            ->route('locations.index')
            ->with('success', 'Lokasi berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit lokasi.
     */
    public function edit(Request $request, Location $location)
    {
        $this->ensureAdmin($request);

        $buildingAreas = BuildingArea::orderBy('name')->get();

        return view(
            'locations.edit',
            compact('location', 'buildingAreas')
        );
    }

    /**
     * Memperbarui lokasi.
     */
    public function update(
        Request $request,
        Location $location
    ) {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'building_area_id' => [
                'required',
                'integer',
                'exists:buildings_areas,id',
            ],
            'name' => [
                'required',
                'string',
                'max:100',
            ],
            'description' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        $location->building_area_id = $validated['building_area_id'];
        $location->name = $validated['name'];
        $location->description = $validated['description'] ?? null;

        $location->save();

        return redirect()
            ->route('locations.index')
            ->with('success', 'Lokasi berhasil diperbarui.');
    }

    /**
     * Menghapus lokasi.
     */
    public function destroy(
        Request $request,
        Location $location
    ) {
        $this->ensureAdmin($request);

        // Lokasi tidak boleh dihapus jika masih digunakan laporan.
        $isUsed = Complaint::where(
            'location_id',
            $location->id
        )->exists();

        if ($isUsed) {
            return back()->withErrors([
                'location' =>
                    'Lokasi tidak dapat dihapus karena masih digunakan oleh laporan.',
            ]);
        }

        $location->delete();

        return redirect()
            ->route('locations.index')
            ->with('success', 'Lokasi berhasil dihapus.');
    }

    // =====================================================
    // MANAJEMEN GEDUNG DAN AREA KAMPUS
    // =====================================================

    /**
     * Menampilkan daftar gedung dan area.
     */
    public function buildingAreasIndex(Request $request)
    {
        $this->ensureAdmin($request);

        $buildingAreas = BuildingArea::orderBy('name')
            ->paginate(10);

        return view(
            'building_areas.index',
            compact('buildingAreas')
        );
    }

    /**
     * Menampilkan formulir tambah gedung atau area.
     */
    public function buildingAreasCreate(Request $request)
    {
        $this->ensureAdmin($request);

        return view('building_areas.create');
    }

    /**
     * Menyimpan gedung atau area baru.
     */
    public function buildingAreasStore(Request $request)
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],
            'type' => [
                'required',
                'in:gedung,area',
            ],
            'description' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        $buildingArea = new BuildingArea();

        $buildingArea->name = $validated['name'];
        $buildingArea->type = $validated['type'];
        $buildingArea->description = $validated['description'] ?? null;

        $buildingArea->save();

        return redirect()
            ->route('building-areas.index')
            ->with('success', 'Gedung atau area berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit gedung atau area.
     */
    public function buildingAreasEdit(
        Request $request,
        BuildingArea $buildingArea
    ) {
        $this->ensureAdmin($request);

        return view(
            'building_areas.edit',
            compact('buildingArea')
        );
    }

    /**
     * Memperbarui gedung atau area.
     */
    public function buildingAreasUpdate(
        Request $request,
        BuildingArea $buildingArea
    ) {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],
            'type' => [
                'required',
                'in:gedung,area',
            ],
            'description' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        $buildingArea->name = $validated['name'];
        $buildingArea->type = $validated['type'];
        $buildingArea->description = $validated['description'] ?? null;

        $buildingArea->save();

        return redirect()
            ->route('building-areas.index')
            ->with('success', 'Gedung atau area berhasil diperbarui.');
    }

    /**
     * Menghapus gedung atau area.
     */
    public function buildingAreasDestroy(
        Request $request,
        BuildingArea $buildingArea
    ) {
        $this->ensureAdmin($request);

        // Gedung atau area tidak boleh dihapus jika masih memiliki lokasi.
        $hasLocations = Location::where(
            'building_area_id',
            $buildingArea->id
        )->exists();

        if ($hasLocations) {
            return back()->withErrors([
                'building_area' =>
                    'Gedung atau area tidak dapat dihapus karena masih memiliki lokasi.',
            ]);
        }

        $buildingArea->delete();

        return redirect()
            ->route('building-areas.index')
            ->with('success', 'Gedung atau area berhasil dihapus.');
    }
}
