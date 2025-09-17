<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $newsList = News::orderBy('created_at', 'desc')->take(3)->get();
        return view('home', compact('newsList'));
    }
}
