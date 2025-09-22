<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Faq;
use App\Models\Page;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'doctors' => Doctor::count(),
            'active_doctors' => Doctor::where('is_active', true)->count(),
            'services' => Service::count(),
            'active_services' => Service::where('is_active', true)->count(),
            'testimonials' => Testimonial::count(),
            'active_testimonials' => Testimonial::where('is_active', true)->count(),
            'faqs' => Faq::count(),
            'active_faqs' => Faq::where('is_active', true)->count(),
            'pages' => Page::count(),
            'published_pages' => Page::where('is_published', true)->count(),
        ];
        
        $recentDoctors = Doctor::latest()->take(5)->get();
        $recentServices = Service::latest()->take(5)->get();
        $recentTestimonials = Testimonial::latest()->take(5)->get();
        
        return view('admin.dashboard', compact('stats', 'recentDoctors', 'recentServices', 'recentTestimonials'));
    }
}
