<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Doctor;
use App\Models\Testimonial;
use App\Models\Faq;
use App\Models\Specialization;
use App\Models\Slider;

class HomeController extends Controller
{
    public function index()
    {
        $featuredServices = Service::where('is_featured', true)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->take(4)
            ->get();
            
        $featuredTestimonials = Testimonial::where('is_featured', true)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->take(3)
            ->get();
            
        $faqs = Faq::where('is_active', true)
            ->orderBy('sort_order')
            ->take(5)
            ->get();
            
        $specializations = Specialization::where('is_active', true)
            ->orderBy('name')
            ->get();
            
        $doctors = Doctor::where('is_active', true)
            ->orderBy('name')
            ->get();
            
        $sliders = Slider::active()
            ->ordered()
            ->get();

        return view('home', compact('featuredServices', 'featuredTestimonials', 'faqs', 'specializations', 'doctors', 'sliders'));
    }
}
