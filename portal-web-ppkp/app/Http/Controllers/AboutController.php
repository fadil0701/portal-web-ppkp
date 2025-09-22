<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Display the about page with dropdown navigation
     */
    public function index()
    {
        $currentPage = request()->get('page', 'profil');
        
        return view('about.index', compact('currentPage'));
    }

    /**
     * Display Profil PPKP page
     */
    public function profil()
    {
        return view('about.profil');
    }

    /**
     * Display Struktur Organisasi page
     */
    public function struktur()
    {
        return view('about.struktur');
    }

    /**
     * Display Visi-misi page
     */
    public function visimisi()
    {
        return view('about.visimisi');
    }
}