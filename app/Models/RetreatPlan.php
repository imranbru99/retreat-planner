<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetreatPlan extends Model
{
    protected $table = 'retreat_plans';

    protected $fillable = ['retreat_name', 'starts_on', 'ends_on', 'center_name', 'teacher_name', 'silent', 'seats_open', 'note'];

    protected $casts = ['starts_on' => 'date', 'ends_on' => 'date', 'silent' => 'boolean'];
}
