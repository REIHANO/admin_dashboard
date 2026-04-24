<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    public function index(Request $request) {
         $experiences = Experience::orderBy('start_year', 'desc')->get();


    if ($request->is('api/*') || $request->wantsJson()) {
        return response()->json([
            'success' => true,
            'data'    => $experiences
        ]);
    }

    return view('admin.experiences.index', compact('experiences'));
    }

    public function create() {
        return view('admin.experiences.create');
    }

    public function store(Request $request) {
        $request->validate([
            'position'     => 'required',
            'company_name' => 'required',
            'location'     => 'required',
            'start_year'   => 'required|numeric',
            'end_year'     => 'nullable|numeric',
            'description'  => 'required',
        ]);

        Experience::create([
            'position'     => $request->position,
            'company_name' => $request->company_name,
            'location'     => $request->location,
            'start_year'   => $request->start_year,
            'end_year'     => $request->end_year,
            'is_current'   => $request->has('is_current') ? 1 : 0,
            'description'  => $request->description,
        ]);

        return redirect()->route('experiences.index')->with('success', 'Data pengalaman berhasil ditambah!');
    }

    public function edit($id) {
        $experience = Experience::findOrFail($id);
        return view('admin.experiences.edit', compact('experience'));
    }

    public function update(Request $request, $id) {
        $experience = Experience::findOrFail($id);

        $request->validate([
            'position'     => 'required',
            'company_name' => 'required',
            'location'     => 'required',
            'start_year'   => 'required|numeric',
            'description'  => 'required',
        ]);

        $data = $request->all();
        $data['is_current'] = $request->has('is_current') ? 1 : 0;

        $experience->update($data);

        return redirect()->route('experiences.index')->with('success', 'Data pengalaman diperbarui!');
    }

    public function destroy($id) {
        Experience::findOrFail($id)->delete();
        return back()->with('success', 'Data berhasil dihapus!');
    }
}