<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class BlogController extends Controller
{
    public function index()
    {
        return Inertia::render('Blog/Index');
    }

    public function detailsBlog($id)
    {
        return Inertia::render('Blog/Details', [
            'id' => $id,
            'title' => 'Article',
        ]);
    }
}
