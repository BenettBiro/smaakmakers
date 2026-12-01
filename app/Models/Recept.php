<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class recept extends Model
{
protected $table = 'recept';   
protected $fillable =['keuken_id','titel','inleiding','bereidingstijd','aantal_personen','kosten_pp','bron'];


public function keuken()
{
    return $this->belongsTo(Keuken::class);
}
public function show(Keuken $keuken)
{
    $keuken->load('recepten');
    return view('Keuken.show', compact('keuken'));
}
}
