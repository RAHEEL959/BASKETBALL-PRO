<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = ['match_title', 'date', 'time', 'venue'];

    public function volunteers()
    {
        return $this->hasMany(\App\Models\Volunteer::class);
    }
}
