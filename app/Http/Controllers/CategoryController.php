<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use Illuminate\Http\Request;

class CategoryController extends Controller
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

    /**
     * Menampilkan daftar kategori.
     */
    public function index(Request $request)
    {
        $this->ensureAdmin($request);

        $categories = Category::orderBy('name')
            ->paginate(10);

        return view('categories.index', compact('categories'));
    }

    /**
     * Menampilkan formulir tambah kategori.
     */
    public function create(Request $request)
    {
        $this->ensureAdmin($request);

        return view('categories.create');
    }

    /**
     * Menyimpan kategori baru.
     */
    public function store(Request $request)
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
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

        $category = new Category();

        $category->name = $validated['name'];
        $category->description = $validated['description'] ?? null;

        $category->save();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit kategori.
     */
    public function edit(Request $request, Category $category)
    {
        $this->ensureAdmin($request);

        return view('categories.edit', compact('category'));
    }

    /**
     * Memperbarui kategori.
     */
    public function update(
        Request $request,
        Category $category
    ) {
        $this->ensureAdmin($request);

        $validated = $request->validate([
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

        $category->name = $validated['name'];
        $category->description = $validated['description'] ?? null;

        $category->save();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Menghapus kategori.
     */
    public function destroy(
        Request $request,
        Category $category
    ) {
        $this->ensureAdmin($request);

        // Memeriksa apakah kategori masih digunakan oleh laporan.
        $isUsed = Complaint::where(
            'category_id',
            $category->id
        )->exists();

        if ($isUsed) {
            return back()->withErrors([
                'category' =>
                    'Kategori tidak dapat dihapus karena masih digunakan oleh laporan.',
            ]);
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
