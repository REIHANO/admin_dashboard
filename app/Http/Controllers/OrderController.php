<?php

namespace App\Http\Controllers;

use App\Models\AboutSection;
use App\Models\Contact;
use App\Models\Experience;
use App\Models\Expertise;
use App\Models\HeroSection;
use App\Models\Order;
use App\Models\Project;
use App\Models\SocialLinks;
use App\Models\Tool;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = \App\Models\Order::latest()->get();
    return view('admin.orders.index', compact('orders'));
    }

    public function dashboard(){
        $heroSectionsCount = HeroSection::count();
        $aboutSectionsCount = AboutSection::count();
        $projectsCount = Project::count();
        $experiencesCount = Experience::count();
        $expertisesCount = Expertise::count();
        $toolsCount = Tool::count();
        $contactsCount = Contact::count();
        $socialLinksCount = SocialLinks::count();

        $contentStats = [
            ['label' => 'Hero Section', 'value' => $heroSectionsCount, 'icon' => 'fas fa-image', 'color' => 'bg-info', 'link' => route('heros.index')],
            ['label' => 'About Section', 'value' => $aboutSectionsCount, 'icon' => 'fas fa-user', 'color' => 'bg-secondary', 'link' => route('abouts.index')],
            ['label' => 'Projects', 'value' => $projectsCount, 'icon' => 'fas fa-briefcase', 'color' => 'bg-primary', 'link' => route('projects.index')],
            ['label' => 'Experiences', 'value' => $experiencesCount, 'icon' => 'fas fa-history', 'color' => 'bg-success', 'link' => route('experiences.index')],
            ['label' => 'Expertises', 'value' => $expertisesCount, 'icon' => 'fas fa-star', 'color' => 'bg-warning', 'link' => route('expertises.index')],
            ['label' => 'Tools', 'value' => $toolsCount, 'icon' => 'fas fa-tools', 'color' => 'bg-danger', 'link' => route('tools.index')],
            ['label' => 'Contacts', 'value' => $contactsCount, 'icon' => 'fas fa-envelope', 'color' => 'bg-dark', 'link' => route('contacts.index')],
            ['label' => 'Social Links', 'value' => $socialLinksCount, 'icon' => 'fas fa-share-alt', 'color' => 'bg-teal', 'link' => route('socials.index')],
        ];

        $chartLabels = collect($contentStats)->pluck('label')->values();
        $chartData = collect($contentStats)->pluck('value')->values();
        $totalContent = collect($contentStats)->sum('value');
        $recentProjects = Project::latest()->take(5)->get();

        return view(
            'admin.dashboard',
            compact('contentStats', 'chartLabels', 'chartData', 'totalContent', 'recentProjects')
        );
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
    public function show(Order $order)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
    $order->update(['status' => $request->status]);
    return back()->with('success', 'Status diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}
