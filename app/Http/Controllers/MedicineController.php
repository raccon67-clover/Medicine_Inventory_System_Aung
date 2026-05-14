<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $medicines = Medicine::all();
        return view('medicine.index', ['medicines' => $medicines]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('medicine.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'medicine_name' => 'required|string|max:255',
            'generic_name' => 'required|string|max:255',
            'category' => 'required|string|in:Tablet,Syrup',
            'qty' => 'required|integer|min:0',
            'expire_date' => 'required|string|max:255',
            'price' => 'required|numeric',
            'status' => 'required|string|in:InStock,NoStock',
        ]);

        Medicine::create($data);

        return redirect()->route('medicine.index')->with('success', 'Added');
    }

    /**
     * Display the specified resource.
     */
    public function show(Medicine $medicine)
    {
        return view('medicine.show', ['medicine' => $medicine]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Medicine $medicine)
    {
            
        return view('medicine.edit', ['medicine' => $medicine]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Medicine $medicine)
    {
         $data = $request->validate([
            'medicine_name' => 'required|string|max:255',
            'generic_name' => 'required|string|max:255',
            'category' => 'required|string|in:Tablet,Syrup',
            'qty' => 'required|integer|min:0',
            'expire_date' => 'required|date',
            'price' => 'required|numeric',
            'status' => 'required|string|in:InStock,NoStock',
        ]);

        $medicine->update($data);

        return redirect()->route('medicine.index')->with('success', 'Updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Medicine $medicine)
    {
         $medicine->delete();

        return redirect()->route('medicine.index')->with('success', 'Removed');
    }
}
