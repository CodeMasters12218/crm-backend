<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'role',
    ];

    public function campaigns()
    {
        return $this->belongsToMany(Campaign::class, 'campaign_contact');
    }
}
