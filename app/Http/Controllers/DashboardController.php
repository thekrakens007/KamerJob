<?php

namespace App\Http\Controllers;

use App\Models\Competence;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        
        $competences = Competence::all();
        return view('dashboard', compact('competences'));
    }
}
