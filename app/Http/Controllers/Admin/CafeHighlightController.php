<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CafeHighlight;
use Illuminate\Support\Facades\Storage;

class CafeHighlightController extends Controller
{
    // Menampilkan halaman daftar foto dan form upload
    public function index()
    {
        $highlights = CafeHighlight::orderBy('order', 'asc')->get();
        return view('admin.highlights.index', compact('highlights')); // Sesuaikan dengan struktur view adminmu
    }

    // Menyimpan foto baru yang di-upload
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Simpan gambar ke folder 'storage/app/public/highlights'
            $imagePath = $request->file('image')->store('highlights', 'public');

            CafeHighlight::create([
                'image' => $imagePath,
                'order' => CafeHighlight::count() + 1,
            ]);
        }

        return redirect()->back()->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    // Menghapus foto
    public function destroy($id)
    {
        $highlight = CafeHighlight::findOrFail($id);

        // Hapus file fisik dari storage
        if (Storage::disk('public')->exists($highlight->image)) {
            Storage::disk('public')->delete($highlight->image);
        }

        $highlight->delete();

        return redirect()->back()->with('success', 'Foto galeri berhasil dihapus.');
    }
}
