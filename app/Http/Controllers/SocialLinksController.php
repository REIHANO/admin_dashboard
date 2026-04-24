<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SocialLinks;
class SocialLinksController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $socials = SocialLinks::all();

        if ($request->is('api/*') || $request->wantsJson()) {
            return response()->json(['success' => true, 'data' => $socials]);
        }

        return view('admin.socials.index', compact('socials'));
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
        $request->validate([
            'platform' => 'required|string|max:255',
            'url'      => 'required|url'
        ]);

        SocialLinks::create($request->all());
        return back()->with('success', 'Social link berhasil ditambahkan!');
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
        $social = SocialLinks::findOrFail($id);
        $request->validate([
            'platform' => 'required|string|max:255',
            'url'      => 'required|url'
        ]);

        $social->update($request->only(['platform', 'url']));
        return back()->with('success', 'Social link berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        SocialLinks::findOrFail($id)->delete();
        return back()->with('success', 'Social link berhasil dihapus!');
    }
}
