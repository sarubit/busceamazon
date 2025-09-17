<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Award;
use App\Models\Laboratory;
use App\Models\News;
use App\Models\Production;
use App\Models\ResearchProject;
use App\Models\Software;
use App\Models\Team;
use App\Models\TechnicalConsultancy;
use App\Models\TrainingCourse;
use App\Models\Event;
use App\Models\Honor;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    public function showNews(News $news)
    {
        return view('admin.show-news', compact('news'));
    }

    public function showLaboratories(Laboratory $laboratory)
    {
        return view('admin.show-laboratories', compact('laboratory'));
    }

    public function showAwards(Award $award)
    {
        return view('admin.show-awards', compact('award'));
    }

    public function showHonors(Honor $honor)
    {
        return view('admin.show-honors', compact('honor'));
    }

    public function showTeams(Team $team)
    {
        return view('admin.show-teams', compact('team'));
    }

    public function showProductions(Production $production)
    {
        return view('admin.show-productions', compact('production'));
    }

    public function showResearchProject(ResearchProject $researchProject)
    {
        return view('admin.show-research-project', compact('researchProject'));
    }

    public function showTechnicalConsultancy(TechnicalConsultancy $technicalConsultancy)
    {
        return view('admin.show-technical-consultancy', compact('technicalConsultancy'));
    }

    public function showTrainingCourse(TrainingCourse $trainingCourse)
    {
        return view('admin.show-training-course', compact('trainingCourse'));
    }

    public function showSoftware(Software $software)
    {
        return view('admin.show-software', compact('software'));
    }

    public function showEvent(Event $event)
    {
        return view('admin.show-event', compact('event'));
    }
}
