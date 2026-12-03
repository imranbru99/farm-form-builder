<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmFormBuilderRecord extends Model
{
    protected $table = 'b0528_record';

    protected $fillable = ['field_code', 'crop_name', 'irrigated', 'external_ref', 'renewal_on', 'sequence_no'];

    protected $casts = ['irrigated' => 'boolean', 'renewal_on' => 'date'];
}
