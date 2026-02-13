<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Street extends Model
{
    protected $fillable = ['name', 'ward_id'];

    public function ward()
    {
        return $this->belongsTo(Ward::class);
    }

    public function households()
    {
        return $this->hasMany(Household::class);
    }
}
