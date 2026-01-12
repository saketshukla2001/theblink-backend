<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarModel;
use App\Models\CarMaker;
use Illuminate\Http\Request;

class CarModelController extends Controller
{
    // ================= INDEX =================
    public function index(Request $request)
{
    $search = $request->query('search');
    $carMakerId = $request->query('car_maker_id');

    $carModels = CarModel::with('carMaker')
        ->when($search, function ($q) use ($search) {
            $q->where('name', 'LIKE', '%' . $search . '%');
        })
        ->when($carMakerId, function ($q) use ($carMakerId) {
            $q->where('car_maker_id', $carMakerId);
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

    $carMakers = CarMaker::orderBy('name')->get();

    return view(
        'admin-views.car-model.index',
        compact('carModels', 'carMakers')
    );
}


    // ================= STORE =================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'car_maker_id' => 'required|exists:car_makers,id',
        ]);

        CarModel::create([
            'name' => $request->name,
            'car_maker_id' => $request->car_maker_id,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Car Model added successfully');
    }

    // ================= EDIT =================
    public function edit($id)
    {
        $editModel = CarModel::findOrFail($id);

        $carModels = CarModel::with('carMaker')
            ->latest()
            ->paginate(10);

        $carMakers = CarMaker::orderBy('name')->get();

        return view(
            'admin-views.car-model.index',
            compact('carModels', 'editModel', 'carMakers')
        );
    }

    // ================= UPDATE =================
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'car_maker_id' => 'required|exists:car_makers,id',
        ]);

        CarModel::where('id', $id)->update([
            'name' => $request->name,
            'car_maker_id' => $request->car_maker_id,
        ]);

        return redirect()
            ->route('admin.car-model.index')
            ->with('success', 'Car Model updated successfully');
    }

    // ================= DELETE =================
    public function delete(Request $request)
    {
        CarModel::where('id', $request->id)->delete();

        return redirect()
            ->back()
            ->with('success', 'Car Model deleted successfully');
    }
}
