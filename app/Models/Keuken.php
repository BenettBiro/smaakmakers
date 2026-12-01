<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keuken extends Model
{
    protected $table = 'keuken';
    protected $fillable = ['name', 'discription'];

    public function recepten()
    {
        return $this->hasMany(Recept::class);
    }
}