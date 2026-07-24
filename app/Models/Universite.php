<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Universite extends Model
{
      // use HasFactory;


      protected $table="universites";

      protected $guarded = ["created_at","updated_at"];
}
