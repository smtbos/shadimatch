<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfileSibling extends Model
{
    protected $fillable = [
        'name',
        'education',
        'occupation',
        'status_id',
    ];

    public function status()
    {
        return $this->belongsTo(Status::class);
    }
}
