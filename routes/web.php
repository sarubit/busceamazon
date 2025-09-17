<?php

use App\Http\Controllers\Ceamazon\BusTrackerController;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\{
    AdminController,
    LoginController
};
use App\Http\Controllers\Ceamazon\{
    AboutController,
    AwardController,
    AwardHonorController,
    HistoryController,
    HonorController,
    OrganogramController,
    TeamController,
    VisualIdentityController
};
use App\Http\Controllers\{
    CalendarController,
    ContactController,
    EventController,
    HomeController,
    ImageController,
    LaboratoryController,
    NewsController,
    ProductionController,
    PostgraduateController,
    ReserveSpaceController,
    ResearchProjectController,
    SoftwareController,
    TechnicalConsultancyController,
    TrainingCourseController
};
use App\Livewire\Admin\{
    AwardTable,
    EventTable,
    HonorTable,
    LaboratoryTable,
    NewsTable,
    ProductionTable,
    ResearchProjectTable,
    SoftwareTable,
    TeamTable,
    TechnicalConsultancyTable,
    TrainingCourseTable,
};

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::prefix('ceamazon')->group(function () {
    Route::get('/sobre', [AboutController::class, 'index'])->name('about');
    Route::get('/nossa-historia', [HistoryController::class, 'index'])->name('history');
    Route::get('/organograma', [OrganogramController::class, 'index'])->name('organogram');
    Route::get('/identidade-visual', [VisualIdentityController::class, 'index'])->name('visual.identity');
    Route::get('/premios-e-honrarias', [AwardHonorController::class, 'index'])->name('award.honor');
    Route::prefix('/equipe')->name('team.')->group(function () {
        Route::controller(TeamController::class)->group(function () {
            Route::get('/{teamType}', 'index')->name('index');
        });
    });
    Route::controller(ReserveSpaceController::class)->group(function () {
        Route::get('/reservar-espaco', 'index')->name('reserve.space');
        Route::post('/reservar-espaco', 'sendMail')->name('reserve.space.send.mail');
    });
    Route::get('/agenda', [CalendarController::class, 'index'])->name('calendar');
});
Route::prefix('servicos')->group(function () {
    Route::prefix('projetos-de-pesquisa')->name('research.project.')->group(function () {
        Route::controller(ResearchProjectController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{researchProject}', 'show')->name('show');
        });
    });
    Route::prefix('treinamentos-e-cursos')->name('training.course.')->group(function () {
        Route::controller(TrainingCourseController::class)->group(function () {
            Route::get('/', 'index')->name('index');
        });
    });
    Route::prefix('consultorias-tecnicas')->name('technical-consultancy.')->group(function () {
        Route::controller(TechnicalConsultancyController::class)->group(function () {
            Route::get('/', 'index')->name('index');
        });
    });
    Route::prefix('produtos')->group(function () {
        Route::prefix('softwares')->name('software.')->group(function () {
            Route::controller(SoftwareController::class)->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/{software}', 'show')->name('show');
            });
        });
    });
});
Route::get('/pos-graduacao', [PostgraduateController::class, 'index'])->name('postgraduate');
Route::controller(ContactController::class)->group(function () {
    Route::get('/contatos', 'index')->name('contact');
    Route::post('/contatos', 'sendMail')->name('contact.send.mail');
});
Route::prefix('noticias')->name('news.')->group(function () {
    Route::controller(NewsController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{news}/{slug}', 'show')->name('show');
    });
});
Route::prefix('eventos-de-aniversaio')->name('event.')->group(function () {
    Route::controller(EventController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{event}/{slug}', 'show')->name('show');
    });
});
Route::prefix('laboratorios')->name('laboratory.')->group(function () {
    Route::controller(LaboratoryController::class)->group(function () {
        Route::get('/{laboratory}', 'show')->name('show');
    });
});
Route::prefix('producoes')->name('productions.')->group(function () {
    Route::controller(ProductionController::class)->group(function () {
        Route::get('/{productionType}', 'index')->name('index');
    });
});
Route::post('/imagem/enviar', [ImageController::class, 'imageUpload'])->name('image.upload');
Route::get('/imagem/limpar', [ImageController::class, 'deleteUnusedImages'])->name('image.clear');

Route::prefix('admin/login')->middleware('guest')->group(function () {
    Route::controller(LoginController::class)->group(function () {
        Route::get('/', 'index')->name('login');
        Route::post('/', 'login')->name('login.login')->middleware('throttle:5,2');
    });
});

Route::prefix('/admin')->middleware('auth')->group(function () {
    Route::get('admin/logout', [LoginController::class, 'logout'])->name('login.logout');
    Route::controller(AdminController::class)->group(function () {
        Route::get('/dashboard', 'index')->name('dashboard');

        Route::get('/equipe', TeamTable::class)->name('admin.teams');
        Route::get('/equipe/ver/{team}', 'showTeams')->name('admin.show.teams');
        Route::prefix('equipe')->name('teams.')->group(function () {
            Route::controller(TeamController::class)->group(function () {
                Route::get('/cadastrar', 'create')->name('create');
                Route::post('/cadastrar', 'store')->name('store');
                Route::get('/editar/{team}', 'edit')->name('edit');
                Route::put('/editar/{team}', 'update')->name('update');
                Route::delete('/deletar/{team}', 'destroy')->name('destroy');
            });
        });

        Route::get('/premios', AwardTable::class)->name('admin.awards');
        Route::get('/premios/ver/{award}', 'showAwards')->name('admin.show.awards');
        Route::prefix('premios')->name('awards.')->group(function () {
            Route::controller(AwardController::class)->group(function () {
                Route::get('/cadastrar', 'create')->name('create');
                Route::post('/cadastrar', 'store')->name('store');
                Route::get('/editar/{award}', 'edit')->name('edit');
                Route::put('/editar/{award}', 'update')->name('update');
                Route::delete('/deletar/{award}', 'destroy')->name('destroy');
            });
        });

        Route::get('/honrarias', HonorTable::class)->name('admin.honors');
        Route::get('/honrarias/ver/{honor}', 'showHonors')->name('admin.show.honors');
        Route::prefix('honrarias')->name('honors.')->group(function () {
            Route::controller(HonorController::class)->group(function () {
                Route::get('/cadastrar', 'create')->name('create');
                Route::post('/cadastrar', 'store')->name('store');
                Route::get('/editar/{honor}', 'edit')->name('edit');
                Route::put('/editar/{honor}', 'update')->name('update');
                Route::delete('/deletar/{honor}', 'destroy')->name('destroy');
            });
        });

        Route::get('/laboratorios', LaboratoryTable::class)->name('admin.laboratories');
        Route::get('/laboratorios/ver/{laboratory}', 'showLaboratories')->name('admin.show.laboratories');
        Route::prefix('laboratorios')->name('laboratory.')->group(function () {
            Route::controller(LaboratoryController::class)->group(function () {
                Route::get('/cadastrar', 'create')->name('create');
                Route::post('/cadastrar', 'store')->name('store');
                Route::get('/editar/{laboratory}', 'edit')->name('edit');
                Route::put('/editar/{laboratory}', 'update')->name('update');
                Route::delete('/deletar/{laboratory}', 'destroy')->name('destroy');
            });
        });

        Route::get('/noticias', NewsTable::class)->name('admin.news');
        Route::get('/noticias/{news}/{slug}', 'showNews')->name('admin.show.news');
        Route::prefix('/noticias')->name('news.')->group(function () {
            Route::controller(NewsController::class)->group(function () {
                Route::get('/cadastrar', 'create')->name('create');
                Route::post('/cadastrar', 'store')->name('store');
                Route::get('/editar/{news}/{slug}', 'edit')->name('edit');
                Route::put('/editar/{news}/{slug}', 'update')->name('update');
                Route::delete('/deletar/{news}', 'destroy')->name('destroy');
            });
        });

        Route::get('/producoes', ProductionTable::class)->name('admin.productions');
        Route::get('/producoes/ver/{production}', 'showProductions')->name('admin.show.productions');
        Route::prefix('producoes')->name('productions.')->group(function () {
            Route::controller(ProductionController::class)->group(function () {
                Route::get('/cadastrar', 'create')->name('create');
                Route::get('/editar/{production}', 'edit')->name('edit');
                Route::delete('/deletar/{production}', 'destroy')->name('destroy');
            });
        });

        Route::prefix('servicos')->group(function () {
            Route::get('/projetos-de-pesquisa', ResearchProjectTable::class)->name('admin.research.projects');
            Route::get('/projetos-de-pesquisa/ver/{researchProject}', 'showResearchProject')->name('admin.show.research.projects');
            Route::prefix('projetos-de-pesquisa')->name('research.projects.')->group(function () {
                Route::controller(ResearchProjectController::class)->group(function () {
                    Route::get('/cadastrar', 'create')->name('create');
                    Route::post('/cadastrar', 'store')->name('store');
                    Route::get('/editar/{researchProject}', 'edit')->name('edit');
                    Route::put('/editar/{researchProject}', 'update')->name('update');
                    Route::delete('/deletar/{researchProject}', 'destroy')->name('destroy');
                });
            });

            Route::get('/treinamentos-e-cursos', TrainingCourseTable::class)->name('admin.training.course');
            Route::get('/treinamentos-e-cursos/ver/{trainingCourse}', 'showTrainingCourse')->name('admin.show.training.course');
            Route::prefix('treinamentos-e-cursos')->name('training.course.')->group(function () {
                Route::controller(TrainingCourseController::class)->group(function () {
                    Route::get('/cadastrar', 'create')->name('create');
                    Route::post('/cadastrar', 'store')->name('store');
                    Route::get('/editar/{trainingCourse}', 'edit')->name('edit');
                    Route::put('/editar/{trainingCourse}', 'update')->name('update');
                    Route::delete('/deletar/{trainingCourse}', 'destroy')->name('destroy');
                });
            });

            Route::get('/consultorias-tecnicas', TechnicalConsultancyTable::class)->name('admin.technical.consultancy');
            Route::get('/consultorias-tecnicas/ver/{technicalConsultancy}', 'showTechnicalConsultancy')->name('admin.show.technical.consultancy');
            Route::prefix('consultorias-tecnicas')->name('technical-consultancy.')->group(function () {
                Route::controller(TechnicalConsultancyController::class)->group(function () {
                    Route::get('/cadastrar', 'create')->name('create');
                    Route::post('/cadastrar', 'store')->name('store');
                    Route::get('/editar/{technicalConsultancy}', 'edit')->name('edit');
                    Route::put('/editar/{technicalConsultancy}', 'update')->name('update');
                    Route::delete('/deletar/{technicalConsultancy}', 'destroy')->name('destroy');
                });
            });
            Route::prefix('produtos')->group(function () {
                Route::get('/softwares', SoftwareTable::class)->name('admin.software');
                Route::get('/softwares/ver/{software}', 'showSoftware')->name('admin.show.software');
                Route::prefix('softwares')->name('software.')->group(function () {
                    Route::controller(SoftwareController::class)->group(function () {
                        Route::get('/cadastrar', 'create')->name('create');
                        Route::post('/cadastrar', 'store')->name('store');
                        Route::get('/editar/{software}', 'edit')->name('edit');
                        Route::put('/editar/{software}', 'update')->name('update');
                        Route::delete('/deletar/{software}', 'destroy')->name('destroy');
                    });
                });
            });
        });

        Route::get('/eventos-de-aniversario', EventTable::class)->name('admin.event');
        Route::get('/eventos-de-aniversario/{event}/{slug}', 'showEvent')->name('admin.show.event');
        Route::prefix('/eventos-de-aniversario')->name('event.')->group(function () {
            Route::controller(EventController::class)->group(function () {
                Route::get('/cadastrar', 'create')->name('create');
                Route::post('/cadastrar', 'store')->name('store');
                Route::get('/editar/{event}/{slug}', 'edit')->name('edit');
                Route::put('/editar/{event}/{slug}', 'update')->name('update');
                Route::delete('/deletar/{event}', 'destroy')->name('destroy');
            });
        });
    });
});

Route::get('/cade-o-onibus', [\App\Http\Controllers\Ceamazon\BusTrackerController::class, 'index'])->name('bus.index');

Route::get('/api/next-location', function () {
    $locations = \App\Models\Location::orderBy('position_time')->get();

    if ($locations->isEmpty()) {
        return response()->json([]);
    }

    $index = Session::get('location_index', 0);
    $location = $locations[$index % $locations->count()];
    Session::put('location_index', $index + 1);

    return response()->json([
        'lat' => $location->latitude,
        'lon' => $location->longitude,
        'time' => $location->position_time->format('d/m/Y H:i'),
    ]);
});

Route::fallback(function () {
    return view('404');
});