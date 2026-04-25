<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;

class CategoryController extends Controller
{
    /**
     * Menampilkan daftar semua category
     * Method: GET
     * Route: /category
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // withCount('products') akan menambahkan kolom 'products_count' 
        // yang berisi jumlah products untuk setiap category
        // Ini lebih efisien daripada menghitung di loop Blade
        $categories = Category::withCount('products')->get();

        // Kirim data ke view category.index
        return view('category.index', compact('categories'));
    }

    /**
     * Menampilkan form untuk membuat category baru
     * Method: GET
     * Route: /category/create
     * 
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('category.create');
    }

    /**
     * Menyimpan category baru ke database
     * Method: POST
     * Route: /category
     * 
     * @param Request $request - Data dari form
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validasi input dari user
        $validated = $request->validate([
            // 'required' = wajib diisi
            // 'string' = harus berupa teks
            // 'max:255' = maksimal 255 karakter
            // 'unique:categories,name' = nama harus unik di tabel categories kolom name
            'name' => 'required|string|max:255|unique:categories,name',
        ], [
            // Pesan error kustom dalam Bahasa Indonesia
            'name.required' => 'Nama category wajib diisi.',
            'name.max' => 'Nama category maksimal 255 karakter.',
            'name.unique' => 'Nama category sudah ada, gunakan nama lain.',
        ]);

        try {
            // Buat category baru dengan data yang sudah divalidasi
            Category::create($validated);

            // Redirect ke halaman index dengan pesan sukses
            return redirect()
                ->route('category.index')
                ->with('success', 'Category berhasil dibuat.');

        } catch (QueryException $e) {
            // Tangkap error database (misal: koneksi gagal, constraint violation)
            Log::error('Category store database error', [
                'message' => $e->getMessage(),
            ]);

            // Redirect kembali dengan pesan error dan data input sebelumnya
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan database saat membuat category.');
        }
    }

    /**
     * Menampilkan form edit category
     * Method: GET
     * Route: /category/edit/{category}
     * 
     * @param Category $category - Model binding otomatis dari Laravel
     * @return \Illuminate\View\View
     */
    public function edit(Category $category)
    {
        // Laravel otomatis mengambil Category berdasarkan ID dari URL
        return view('category.edit', compact('category'));
    }

    /**
     * Mengupdate category di database
     * Method: PUT
     * Route: /category/update/{id}
     * 
     * @param Request $request - Data dari form
     * @param int $id - ID category yang akan diupdate
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        // Cari category berdasarkan ID, error 404 jika tidak ditemukan
        $category = Category::findOrFail($id);

        // Validasi dengan pengecualian untuk nama yang sama (milik category ini sendiri)
        $validated = $request->validate([
            // 'unique:categories,name,'.$id artinya:
            // - Cek keunikan di tabel categories kolom name
            // - KECUALI record dengan ID = $id (category yang sedang diedit)
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
        ], [
            'name.required' => 'Nama category wajib diisi.',
            'name.max' => 'Nama category maksimal 255 karakter.',
            'name.unique' => 'Nama category sudah ada, gunakan nama lain.',
        ]);

        try {
            // Update category dengan data baru
            $category->update($validated);

            return redirect()
                ->route('category.index')
                ->with('success', 'Category berhasil diperbarui.');

        } catch (QueryException $e) {
            Log::error('Category update database error', [
                'message' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan database saat memperbarui category.');
        }
    }

    /**
     * Menghapus category dari database
     * Method: DELETE
     * Route: /category/delete/{id}
     * 
     * @param int $id - ID category yang akan dihapus
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete($id)
    {
        // Cari category, error 404 jika tidak ada
        $category = Category::findOrFail($id);

        // Hapus category (products terkait juga akan terhapus karena cascadeOnDelete)
        $category->delete();

        return redirect()
            ->route('category.index')
            ->with('success', 'Category berhasil dihapus.');
    }
}