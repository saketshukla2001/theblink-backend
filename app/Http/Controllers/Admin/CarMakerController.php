<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarMaker;
use Illuminate\Http\Request;

class CarMakerController extends Controller
{
    public function index(Request $request)
{
    $search = $request->query('search');

    $carMakers = CarMaker::when($search, function ($query) use ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('admin-views.car-maker.index', compact('carMakers'));
}


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        CarMaker::create([
            'name' => $request->name,
        ]);

        return back()->with('success', 'Car Maker added successfully');
    }

    public function edit($id)
    {
        $editMaker = CarMaker::findOrFail($id);
        $carMakers = CarMaker::latest()->paginate(10);

        return view('admin-views.car-maker.index', compact('carMakers', 'editMaker'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        CarMaker::where('id', $id)->update([
            'name' => $request->name,
        ]);

        return redirect()
            ->route('admin.car-maker.index')
            ->with('success', 'Car Maker updated successfully');
    }

    public function delete(Request $request)
    {
        CarMaker::where('id', $request->id)->delete();
        return back()->with('success', 'Car Maker deleted');
    }
}
