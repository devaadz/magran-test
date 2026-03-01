<?php

namespace App\Http\Controllers;

class DocumentationController extends Controller
{
    /**
     * Show public documentation page (no authentication required)
     */
    public function index()
    {
        return view('documentation');
    }
}
