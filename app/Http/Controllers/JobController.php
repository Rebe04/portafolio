<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function show(Job $job)
    {

        return view('jobs.show', compact('job'));
    }
}
