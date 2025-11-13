<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeApmController extends Controller
{
    public function index()
    {
        return view('apm.index', [
            'title' => 'APM RS Bhayangkara Palu'
        ]);
    }
}
