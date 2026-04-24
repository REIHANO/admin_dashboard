<?php

namespace App\Http\Controllers;

use App\Models\HeroSection;
use Illuminate\Http\Request;

class HeroSectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $heros = HeroSection::all();

    // JIKA dipanggil via API atau header meminta JSON
    if ($request->is('api/*') || $request->wantsJson()) {
        return response()->json([
            'status' => 'success',
            'data'   => $heros
        ], 200);
    }

    // JIKA dibuka biasa di browser admin
    return view('admin.heros.index', compact('heros'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // 1. Cari data berdasarkan ID
    $hero = HeroSection::findOrFail($id);
    
    // 2. Validasi data (Ubah image_url menjadi 'image' dengan tipe file)
    $request->validate([
        'badge'       => 'required|string|max:255',
        'headline'    => 'required|string',
        'subheadline' => 'required|string',
        'cta_text'    => 'required|string',
        'cta_link'    => 'required|string',
        'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048' // Validasi file gambar
    ]);

    // 3. Ambil semua input kecuali image (karena image diproses manual)
    $data = $request->except(['image']);

    // 4. Logika Upload File
    if ($request->hasFile('image')) {
        // Hapus foto lama jika ada (optional agar storage tidak penuh)
        if ($hero->image_url && file_exists(public_path($hero->image_url))) {
            unlink(public_path($hero->image_url));
        }

        $file = $request->file('image');
        $fileName = time() . '_' . $file->getClientOriginalName();
        
        // Simpan ke public/assets/img agar mudah diakses frontend
        $file->move(public_path('assets/img'), $fileName);
        
        // Masukkan path baru ke dalam array data
        $data['image_url'] = 'assets/img/' . $fileName;
    }

    // 5. Update menggunakan variabel yang benar ($hero, bukan $about)
    $hero->update($data);

    return back()->with('success', 'Data Hero berhasil diperbarui!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
