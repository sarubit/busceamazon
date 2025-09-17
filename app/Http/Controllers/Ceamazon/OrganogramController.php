<?php

namespace App\Http\Controllers\Ceamazon;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganogramController extends Controller
{
    public function index(): View
    {
        return view('ceamazon.organogram');
    }
}
