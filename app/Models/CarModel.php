<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarModel extends Model
{
    protected $table = 'car_models';

    protected $fillable = [
        'name',
        'car_maker_id', 
    ];

    // ================= RELATIONSHIPS =================

    // Car Model → belongs to Car Maker
    public function carMaker()
    {
        return $this->belongsTo(CarMaker::class, 'car_maker_id');
    }

    // Car Model → has many Model Years
    public function modelYears()
    {
        return $this->hasMany(ModelYear::class, 'car_model_id');
    }
}
