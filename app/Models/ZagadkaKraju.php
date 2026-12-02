<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ZagadkaKraju extends Model
{
    protected $table = 'zagadka_krajus';

    protected $fillable = ['obrazek', 'odpowiedz'];
}