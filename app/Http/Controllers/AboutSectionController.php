<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AboutSection;
class AboutSectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $abouts = AboutSection::with(['expertises', 'tools'])->get();

    // JIKA dipanggil via API atau header meminta JSON
    if ($request->is('api/*') || $request->wantsJson()) {
        return response()->json([
            'status' => 'success',
            'data'   => $abouts
        ], 200);
    }

    // JIKA dibuka biasa di browser admin
    return view('admin.abouts.index', compact('abouts'));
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
        $about = AboutSection::findOrFail($id);
        
        $request->validate([
            'description' => 'required|string'
        ]);

        $about->update($request->only('description'));

        return back()->with('success', 'Deskripsi berhasil diperbarui!');
    
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        AboutSection::findOrFail($id)->delete();
        return back()->with('success', 'Data berhasil dihapus!');
    }
}
