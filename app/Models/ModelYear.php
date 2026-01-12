<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModelYear extends Model
{
    protected $table = 'model_years';

    protected $fillable = [
        'car_model_id',
        'year',
    ];

    /**
     * Relation: Model Year belongs to Car Model
     */
    public function carModel()
    {
        return $this->belongsTo(CarModel::class, 'car_model_id');
    }
}
