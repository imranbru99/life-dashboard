<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LifePulse extends Model
{
    protected $table = 'life_pulses';

    protected $fillable = ['week_of', 'work', 'body', 'people', 'money'];

    protected $casts = ['week_of' => 'date'];
}
