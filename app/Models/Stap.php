<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stap extends Model
{
  protected $table ='stap';
 protected $fillable =['recept_id','volgnummer','beschrijving','tip'];
}
