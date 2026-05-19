<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AIModel extends Model
{
    protected $fillable = [
        'name',
        'version',
        'algorithm',
        'trained_on',
        'performance_auc',
    ];

    

    public function predictions()
    {
        return $this->hasMany(Prediction::class);
    }
}
