<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Modification;
use Illuminate\Http\Request;

class ModificationController extends Controller
{
    /**
     * List modifications
     */
    public function index(Request $request)
{
    $search = $request->query('search');

    $modifications = Modification::with(['carModel', 'carModelYear'])
        ->when($search, function ($q) use ($search) {
            $q->where('name', 'LIKE', '%' . $search . '%');
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('admin-views.modification.index', compact('modifications'));
}


    /**
     * Store new modification
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:100',
            'car_model_id'      => 'required|exists:car_models,id',
            'car_model_year_id' => 'required|exists:model_years,id',
        ]);

        Modification::create([
            'name'              => $request->name,
            'car_model_id'      => $request->car_model_id,
            'car_model_year_id' => $request->car_model_year_id,
        ]);

        return back()->with('success', 'Modification added successfully');
    }

    /**
     * Edit modification
     */
    public function edit($id)
    {
        $editModification = Modification::findOrFail($id);

        $modifications = Modification::with(['carModel', 'carModelYear'])
            ->latest()
            ->paginate(10);

        return view(
            'admin-views.modification.index',
            compact('modifications', 'editModification')
        );
    }

    /**
     * Update modification
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'              => 'required|string|max:100',
            'car_model_id'      => 'required|exists:car_models,id',
            'car_model_year_id' => 'required|exists:model_years,id',
        ]);

        $modification = Modification::findOrFail($id);

        $modification->update([
            'name'              => $request->name,
            'car_model_id'      => $request->car_model_id,
            'car_model_year_id' => $request->car_model_year_id,
        ]);

        return redirect()
            ->route('admin.modification.index')
            ->with('success', 'Modification updated successfully');
    }

    /**
     * Delete modification
     */
    public function delete(Request $request)
    {
        Modification::where('id', $request->id)->delete();

        return back()->with('success', 'Modification deleted');
    }

    /**
     * 🔥 AJAX: Get Modifications by Model Year
     * URL: /admin/model-year/get-modifications?model_year_id=ID
     */
    public function getByModelYear(Request $request)
    {
        $request->validate([
            'model_year_id' => 'required|exists:model_years,id',
        ]);

        $modifications = Modification::where(
                'car_model_year_id',
                $request->model_year_id
            )
            ->orderBy('name')
            ->get([
                'id',
                'name'
            ]);

        return response()->json($modifications);
    }
}
