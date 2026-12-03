<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmFormBuilderCash extends Model
{
    protected $table = 'b0528_cash';

    protected $fillable = ['money_title', 'issued_on', 'due_on', 'receipt_sent', 'currency_code', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'due_on' => 'date', 'receipt_sent' => 'boolean'];
}
