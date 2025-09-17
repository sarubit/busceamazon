<?php

namespace App\Http\Controllers;

use App\Http\Requests\TrainigCourseRequest;
use App\Models\TrainingCourse;
use Illuminate\Support\Str;

class TrainingCourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = TrainingCourse::all();
        return view('services.index-training-course', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('services.create-edit-training-course');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TrainigCourseRequest $request)
    {
        $saved = TrainingCourse::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'workload' => $request->workload,
            'estimated_offer' => $request->estimated_offer,
            'description' => $request->description
        ]);

        if ($saved) {
            return redirect(route('admin.show.training.course', $saved->slug))->with('success', 'Curso cadastrado com sucesso!');
        } else {
            return redirect(route('training.course.create'))->with('error', 'Falha ao cadastrar curso.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(TrainingCourse $trainingCourse)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TrainingCourse $trainingCourse)
    {
        return view('services.create-edit-training-course', compact('trainingCourse'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TrainigCourseRequest $request, TrainingCourse $trainingCourse)
    {
        $saved = $trainingCourse->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'workload' => $request->workload,
            'estimated_offer' => $request->estimated_offer,
            'description' => $request->description
        ]);

        if ($saved) {
            return redirect(route('admin.show.training.course', $trainingCourse->slug))->with('success', 'Curso atualizado com sucesso!');
        } else {
            return redirect(route('training.course.update', $trainingCourse->slug))->with('error', 'Falha ao atualizar curso.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TrainingCourse $trainingCourse)
    {
        $trainingCourse->delete();

        return redirect()->route('admin.training.course')->with('success', 'Curso deletado com sucesso!');
    }
}
