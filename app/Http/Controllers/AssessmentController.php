<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class AssessmentController extends Controller
{
    public function pretest(): Response
    {
        return Inertia::render('Pretest', [
            'title' => 'Pretest Self-Efficacy',
        ]);
    }

    public function posttest(): Response
    {
        return Inertia::render('Posttest', [
            'title' => 'Posttest Self-Efficacy',
        ]);
    }
}
