<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Product;
use App\Models\TeamMember;
use App\Models\Project;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Page d'accueil (Accueil)
     */
    public function index()
    {
        $services = Service::where('is_active', true)
            ->orderBy('order', 'asc')
            ->get();

        $featuredProducts = Product::where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('order', 'asc')
            ->take(6)
            ->get();

        if ($featuredProducts->isEmpty()) {
            $featuredProducts = Product::where('is_active', true)
                ->orderBy('order', 'asc')
                ->take(6)
                ->get();
        }

        return view('index', compact('services', 'featuredProducts'));
    }

    /**
     * Page Boutique & Équipements
     */
    public function boutique()
    {
        $products = Product::where('is_active', true)
            ->orderBy('order', 'asc')
            ->get();

        return view('boutique', compact('products'));
    }

    /**
     * Page Membres & Fondateurs
     */
    public function membres()
    {
        $founders = TeamMember::where('is_active', true)
            ->where('category', 'fondateur')
            ->orderBy('order', 'asc')
            ->get();

        $team = TeamMember::where('is_active', true)
            ->where('category', 'equipe')
            ->orderBy('order', 'asc')
            ->get();

        return view('membres', compact('founders', 'team'));
    }

    /**
     * Page Le Laboratoire (Recherche & R&D)
     */
    public function labo()
    {
        $projects = Project::where('is_active', true)
            ->where('type', 'labo')
            ->orderBy('order', 'asc')
            ->get();

        return view('labo', compact('projects'));
    }

    /**
     * Page L'Atelier (Prototypage & Fabrication)
     */
    public function atelier()
    {
        $projects = Project::where('is_active', true)
            ->where('type', 'atelier')
            ->orderBy('order', 'asc')
            ->get();

        return view('atelier', compact('projects'));
    }

    /**
     * Page Toutes les Expertises
     */
    public function expertises()
    {
        $services = Service::where('is_active', true)
            ->orderBy('order', 'asc')
            ->get();

        return view('expertises', compact('services'));
    }

    /**
     * Page À Propos
     */
    public function apropos()
    {
        $services = Service::where('is_active', true)
            ->orderBy('order', 'asc')
            ->take(6)
            ->get();

        $founders = TeamMember::where('is_active', true)
            ->where('category', 'fondateur')
            ->orderBy('order', 'asc')
            ->get();

        return view('apropos', compact('services', 'founders'));
    }

    /**
     * Page Contact
     */
    public function contact()
    {
        return view('contact');
    }
}
