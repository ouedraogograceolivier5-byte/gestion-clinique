<?php
namespace App\Http\Controllers;

class PatientController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'medecins' => \App\Models\User::where('role', 'medecin')->count(),
        ];

        return view('patient.dashboard', compact('stats'));
    }
}