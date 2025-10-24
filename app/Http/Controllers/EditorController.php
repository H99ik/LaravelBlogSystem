<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EditorController extends Controller
{
    /**
     * Display the editor dashboard.
     */
    public function index()
    {
        return view('editor.dashboard');
    }
}