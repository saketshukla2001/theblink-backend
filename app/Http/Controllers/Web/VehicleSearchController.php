<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CarModel;
use App\Models\ModelYear;
use App\Models\Modification;

class VehicleSearchController extends Controller
{
    // MAKER → MODEL
    public function getModels($makerId)
    {
        return CarModel::where('car_maker_id', $makerId)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
    }

    // MODEL → YEAR
    public function getYears($modelId)
    {
        return ModelYear::where('car_model_id', $modelId)
            ->select('id', 'year')
            ->orderBy('year', 'DESC')
            ->get();
    }


    public function getModifications($modelYearId)
    {
        return Modification::where('car_model_year_id', $modelYearId)
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
    }
}
