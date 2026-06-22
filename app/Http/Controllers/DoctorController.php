<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $doctors = Doctor:: all();
        return view('doctors.index', compact('doctors'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('doctors.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'  => 'required',
            'body'   => 'required',
            'image'  => 'required|image|max:2048',
            'status' => 'required',
        ]);

        $validated['image'] = $request->file('image')->store('doctors', 'public');

        Doctor::create($validated);
        return redirect()->route('doctors.index')->with('success', 'Doctor created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('doctors.show', compact('doctor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    // public function edit(Doctor $doctor)
    public function edit($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('doctors.edit', compact('doctor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title'  => 'required',
            'body'   => 'required',
            'image'  => 'nullable|image|max:2048',
            'status' => 'required',
        ]);

        $doctor = Doctor::findOrFail($id);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('doctors', 'public');
        } else {
            unset($validated['image']);
        }

        $doctor->update($validated);
        return redirect()->route('doctors.index')->with('success', 'Doctor updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    // public function destroy(Doctor $doctor)
     public function destroy($id)
    {
        $doctor = Doctor:: findOrFail($id); // Find the doctor
        $doctor->delete(); //Delete the Doctor
        return redirect()->route('doctors.index')->with('success', 'Doctor deleted successfully!');
    }
}
