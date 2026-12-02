<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ZagadkaMarki extends Model
{
    protected $table = 'zagadka_markis';

    protected $fillable = ['obrazek', 'odpowiedz'];
}