<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'date_of_birth',
        'time_of_birth',
        'place_of_birth',
        'gender',
        'image',
        'city',
        'address',
        'father',
        'mother',
        'father_occupation',
        'mother_occupation',
        'father_contact',
        'mother_contact',
        'maternal',
        'rasi_id',
        'nakshatra_id',
        'nadi_id',
        'is_manglik',
        'height_feet',
        'height_inches',
        'weight',
        'education',
        'occupation',
        'status_id',
    ];

    public function rashi()
    {
        return $this->belongsTo(Rashi::class);
    }
    
    public function nakshtra()
    {
        return $this->belongsTo(Nakshtra::class);
    }

    public function nadi()
    {
        return $this->belongsTo(Nadi::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function siblings()
    {
        return $this->hasMany(ProfileSibling::class);
    }
}
