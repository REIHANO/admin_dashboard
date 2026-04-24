<?php

namespace App\Http\Controllers;

use App\Models\Expertise;
use Illuminate\Http\Request;

class ExpertiseController extends Controller
{
   
    public function index(Request $request)
    {
        $expertises = Expertise::all();

        if ($request->is('api/*') || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data'    => $expertises
            ]);
        }

        return view('admin.expertises.index', compact('expertises'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'about_id' => 'required|integer',
            'name'     => 'required|string|max:255'
        ]);

        Expertise::create($request->all());

        return back()->with('success', 'Expertise berhasil ditambahkan!');
    }

    /**
     * UPDATE: Ubah Nama Tool
     */
    public function update(Request $request, $id)
    {
        $expertise = Expertise::findOrFail($id); 
        
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $expertise->update($request->only('name'));

        return back()->with('success', 'Expertise berhasil diperbarui!');
    }

    /**
     * DESTROY: Hapus Tool
     */
    public function destroy($id)
    {
        $expertise = Expertise::findOrFail($id);
        $expertise->delete();

        return back()->with('success', 'Expertise berhasil dihapus!');
    }
}