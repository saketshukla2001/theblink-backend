<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ModelYear;
use App\Models\CarModel;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ModelYearController extends Controller
{
    /**
     * List model years
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
    
        $modelYears = ModelYear::with('carModel')
            ->when($search, function ($q) use ($search) {
                $q->where('year', 'LIKE', '%' . $search . '%');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();
    
        $carModels = CarModel::orderBy('name')->get();
    
        return view(
            'admin-views.model-year.index',
            compact('modelYears', 'carModels')
        );
    }
    

    /**
     * Store model year
     */
    public function store(Request $request)
    {
        $request->validate([
            'car_model_id' => 'required|exists:car_models,id',
            'year'         => 'required|string|max:10',
        ]);

        ModelYear::create([
            'car_model_id' => $request->car_model_id,
            'year'         => $request->year,
        ]);

        return back()->with('success', 'Model Year added successfully');
    }

    /**
     * Edit model year
     */
    public function edit($id)
    {
        $editYear = ModelYear::findOrFail($id);

        $modelYears = ModelYear::with('carModel')
            ->latest()
            ->paginate(10);

        $carModels = CarModel::orderBy('name')->get();

        return view(
            'admin-views.model-year.index',
            compact('modelYears', 'editYear', 'carModels')
        );
    }

    /**
     * Update model year
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'car_model_id' => 'required|exists:car_models,id',
            'year'         => 'required|string|max:10',
        ]);

        ModelYear::where('id', $id)->update([
            'car_model_id' => $request->car_model_id,
            'year'         => $request->year,
        ]);

        return redirect()
            ->route('admin.model-year.index')
            ->with('success', 'Model Year updated successfully');
    }

    /**
     * Delete model year
     */
    public function delete(Request $request)
    {
        ModelYear::where('id', $request->id)->delete();

        return back()->with('success', 'Model Year deleted');
    }

    /**
     * 🔥 AJAX: Get years by car model (MOST IMPORTANT)
     * URL: /admin/car-model/get-years?car_model_id=ID
     */
    public function getByCarModel(Request $request): JsonResponse
    {
        $request->validate([
            'car_model_id' => 'required|exists:car_models,id',
        ]);

        $years = ModelYear::where('car_model_id', $request->car_model_id)
            ->orderBy('year', 'desc')
            ->get(['id', 'year']);

        return response()->json($years);
    }
}
