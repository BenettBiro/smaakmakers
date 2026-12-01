<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recept;

class ReceptController extends Controller
{
  public function index()
{
    // Lijst alle categorieën ophalen
    $Recept = Recept::all();
    return view('Recept.index', compact('Recept'));
}

}
