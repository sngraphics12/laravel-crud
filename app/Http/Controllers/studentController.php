<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class studentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::all();
       return view('view', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('register');
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $students = new Student();
        $students ->name = $request->name;
        $students ->email = $request->email;
        $students ->password = $request->pass;
        $students ->save();
        return redirect('form');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
      
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $students = Student::find($id);
        return view('edit', compact('students'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $students = Student::find($id);
        $students ->name = $request->name;
        $students ->email = $request->email;
        $students ->password = $request->pass;
        $students ->update();
        return redirect('show-data');
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $students = Student::find($id);
        $students ->delete();
        return redirect('show-data');
        
    }
}
