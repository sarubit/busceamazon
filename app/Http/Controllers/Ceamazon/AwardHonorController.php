<?php

namespace App\Http\Controllers\Ceamazon;

use App\Http\Controllers\Controller;
use App\Models\Award;
use App\Models\Honor;
use Illuminate\View\View;

class AwardHonorController extends Controller
{
    public function index(): View
    {
        $awards = Award::all();
        $honors = Honor::all();
        return view('ceamazon.award-honor', compact('awards', 'honors'));
    }

}
