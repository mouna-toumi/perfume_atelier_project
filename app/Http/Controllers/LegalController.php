<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class LegalController extends Controller
{
    public function mentionsLegales()
    {
        return Inertia::render('Legal/MentionsLegales');
    }

    public function privacy()
    {
        return Inertia::render('Legal/Privacy');
    }

    public function terms()
    {
        return Inertia::render('Legal/Terms');
    }
}
