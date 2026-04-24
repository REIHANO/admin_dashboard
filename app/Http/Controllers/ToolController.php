<?php

namespace App\Http\Controllers;

use App\Models\Tool;
use Illuminate\Http\Request;

class ToolController extends Controller
{
   
    public function index(Request $request)
    {
        $tools = Tool::all();

        if ($request->is('api/*') || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data'    => $tools
            ]);
        }

        return view('admin.tools.index', compact('tools'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'about_id' => 'required|integer',
            'name'     => 'required|string|max:255'
        ]);

        Tool::create($request->all());

        return back()->with('success', 'Tool berhasil ditambahkan!');
    }

    /**
     * UPDATE: Ubah Nama Tool
     */
    public function update(Request $request, $id)
    {
        $tool = Tool::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $tool->update($request->only('name'));

        return back()->with('success', 'Tool berhasil diperbarui!');
    }

    /**
     * DESTROY: Hapus Tool
     */
    public function destroy($id)
    {
        $tool = Tool::findOrFail($id);
        $tool->delete();

        return back()->with('success', 'Tool berhasil dihapus!');
    }
}