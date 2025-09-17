<?php

namespace App\Http\Controllers;

use App\Models\Postgraduate;
use Illuminate\Http\Request;

class PostgraduateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('postgraduate');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Postgraduate $postgraduate)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Postgraduate $postgraduate)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Postgraduate $postgraduate)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Postgraduate $postgraduate)
    {
        //
    }
}
