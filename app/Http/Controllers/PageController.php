<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function about()
    {
        return view('about');
    }

    public function service()
    {
        return view('service');
    }

    public function serviceSingle()
    {
        return view('service-single');
    }

    public function project()
    {
        return view('project');
    }

    public function projectSingle()
    {
        return view('project-single');
    }

    public function blog()
    {
        return view('blog');
    }

    public function blogSingle()
    {
        return view('blog-single');
    }

    public function team()
    {
        return view('team');
    }

    public function pricing()
    {
        return view('pricing');
    }
}
