<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Volunteer extends Model
{
    protected $fillable = ['schedule_id', 'name', 'message'];

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }
}
