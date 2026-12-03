<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmFormBuilderCrew extends Model
{
    protected $table = 'b0528_crew';

    protected $fillable = ['crew_name', 'shift_name', 'phone_no', 'station_name', 'overtime_ok', 'language_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
