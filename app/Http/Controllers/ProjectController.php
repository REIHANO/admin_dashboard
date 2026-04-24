<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class ProjectController extends Controller
{
public function index(Request $request) {
       $projects = Project::orderBy('year', 'desc')->get();


    if ($request->is('api/*') || $request->wantsJson()) {
        return response()->json([
            'success' => true,
            'data'    => $projects
        ]);
    }

    return view('admin.projects.index', compact('projects'));
    }

   
    public function create() {
        return view('admin.projects.create');
    }

   
    public function store(Request $request) {
        $request->validate([
            'title' => 'required',
            'category' => 'required',
            'year' => 'required',
            'image' => 'required|image|max:2048'
        ]);

        $imageName = time().'.'.$request->image->extension();  
        $request->image->move(public_path('images/projects'), $imageName);

        Project::create([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'category' => $request->category,
            'year' => $request->year,
            'image_url' => $imageName,
            'description' => $request->description,
        ]);

        return redirect()->route('projects.index')->with('success', 'Proyek berhasil ditambah!');
    }

    public function edit(Project $project) {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, $id) {

    $project = \App\Models\Project::findOrFail($id);

    $data = $request->all();
  

    $data['slug'] = \Illuminate\Support\Str::slug($request->title);

        $request->validate([
            'title' => 'required',
            'category' => 'required',
            'year' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->title);

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();  
            $request->image->move(public_path('images/projects'), $imageName);
            $data['image_url'] = $imageName;
        }

        $project->update($data);

        return redirect()->route('projects.index')->with('success', 'Proyek berhasil diperbarui!');
    }

   
    
    public function destroy(Project $project) {
        $project->delete();
        return back()->with('success', 'Proyek berhasil dihapus!');
    }
}

