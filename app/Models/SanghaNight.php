<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SanghaNight extends Model
{
    protected $table = 'sangha_nights';

    protected $fillable = ['group_name', 'sat_on', 'center_name', 'teacher_name', 'cushions', 'beginners', 'note'];

    protected $casts = ['sat_on' => 'date', 'beginners' => 'boolean'];
}
