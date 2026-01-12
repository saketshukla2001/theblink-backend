<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modification extends Model
{
    protected $table = 'modifications';

    protected $fillable = [
        'name',
        'car_model_id',
        'car_model_year_id',
    ];

    // ✅ Modification → belongs to Car Model
    public function carModel()
    {
        return $this->belongsTo(CarModel::class, 'car_model_id');
    }

    // ✅ Modification → belongs to Model Year
    public function carModelYear()
    {
        return $this->belongsTo(ModelYear::class, 'car_model_year_id');
    }
}
