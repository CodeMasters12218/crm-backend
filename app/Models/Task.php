<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'campaign_id',
        'title',
        'description',
        'status',
        'priority',
        'due_date',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }
}

