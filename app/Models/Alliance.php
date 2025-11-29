<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alliance extends Model
{
    protected $fillable = [
        'name',
        'status',
        'usage_date',
        'registration_date'
    ];

    /* RELATIONSHIPS */

    public function client_category()
    {
        return $this->belongsTo(ClientCategory::class);
    }
}
