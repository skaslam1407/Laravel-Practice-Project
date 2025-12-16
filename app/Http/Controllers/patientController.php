<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class patientController extends Controller
{
public function index($id = null)
    {
        if ($id) {
            // Logic when ID is present
            return view('patient', compact('id'));
        }

        // Logic when ID is missing
        return view('patient');
    }
}
