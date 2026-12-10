<?php

namespace App\Http\Controllers;

use App\Models\Post;

class HomeController extends Controller
{
    public function index()
    {
        return view('pages.home');
    }

    public function psbPage()
    {
        return view('pages.psb');
    }

    public function detailPost($slug)
    {
        $post = Post::where('slug', $slug)->first();

        if (! $post) {
            return redirect()->route('home');
        }

        return view('pages.home', compact('post'));
    }
}