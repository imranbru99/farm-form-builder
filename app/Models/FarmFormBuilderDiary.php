<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmFormBuilderDiary extends Model
{
    protected $table = 'b0528_diary';

    protected $fillable = ['entry_title', 'happened_at', 'entry_body', 'severity', 'cost_impact', 'next_step'];

    protected $casts = ['happened_at' => 'datetime', 'cost_impact' => 'decimal:2'];
}
