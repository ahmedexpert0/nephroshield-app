<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comorbidity extends Model
{
    protected $fillable = ['name'];

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'user_comorbidities'
        );
    }
}
