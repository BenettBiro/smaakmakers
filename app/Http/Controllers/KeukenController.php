<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Keuken;

class KeukenController extends Controller
{
      public function index()
{
    // Lijst alle categorieën ophalen
    $keuken = Keuken::all();
    return view('Keuken.index', compact('keuken'));
}
public function show(Keuken $keuken)
{
 $keuken->load('recepten');
  return view ('Keuken.show', compact('keuken'));
}
}
