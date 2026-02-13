<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'email'];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function households()
    {
        return $this->hasMany(Household::class);
    }
}
