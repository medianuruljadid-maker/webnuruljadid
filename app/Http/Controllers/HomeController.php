<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Caregiver;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredPost = Post::latest()->first();
        $recentPosts = Post::latest()->skip(1)->take(5)->get();
        $caregivers = Caregiver::orderBy('sort_order')->take(4)->get();

        return view('pages.home', compact('featuredPost', 'recentPosts', 'caregivers'));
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
