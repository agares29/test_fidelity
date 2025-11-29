<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class AllianceController extends Controller
{
    public function index()
    {
        return Inertia::render('Alliances', [
            'category' => session('category'),
            'username' => env('API_USERNAME'),
            'password' => env('API_PASSWORD'),
        ]);
    }
}
