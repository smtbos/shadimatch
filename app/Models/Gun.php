<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gun extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'male_rashi_id',
        'male_nakshtra_id',
        'female_rashi_id',
        'female_nakshtra_id',
        'gun',
    ];

    public function maleRashi()
    {
        return $this->belongsTo(Rashi::class, 'male_rashi_id');
    }

    public function maleNakshtra()
    {
        return $this->belongsTo(Nakshtra::class, 'male_nakshtra_id');
    }

    public function femaleRashi()
    {
        return $this->belongsTo(Rashi::class, 'female_rashi_id');
    }

    public function femaleNakshtra()
    {
        return $this->belongsTo(Nakshtra::class, 'female_nakshtra_id');
    }
}
