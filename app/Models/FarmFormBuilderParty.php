<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmFormBuilderParty extends Model
{
    protected $table = 'b0528_party';

    protected $fillable = ['account_name', 'contact_name', 'account_note', 'reference_code', 'handler_name', 'sequence_no'];

    protected $casts = [];
}
