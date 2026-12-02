<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WellCheck extends Model
{
    protected $table = 'well_checks';

    protected $fillable = ['for_date', 'slept_ok', 'moved', 'kind_act'];

    protected $casts = ['for_date' => 'date', 'slept_ok' => 'boolean', 'moved' => 'boolean'];
}
