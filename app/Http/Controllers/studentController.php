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
<<<<<<< HEAD
=======

>>>>>>> ae1127a9e6599e60f5873302b45061660f977fc1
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
<<<<<<< HEAD
    public function edit(int $id)
    {
        $students = Student::find($id);
        return view('edit', compact('students'));
=======
    public function edit(string $id)
    {
        //
>>>>>>> ae1127a9e6599e60f5873302b45061660f977fc1
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
<<<<<<< HEAD
        $students = Student::find($id);
        $students ->name = $request->name;
        $students ->email = $request->email;
        $students ->password = $request->pass;
        $students ->update();
        return redirect('show-data');
        
=======
        //
>>>>>>> ae1127a9e6599e60f5873302b45061660f977fc1
    }

    /**
     * Remove the specified resource from storage.
     */
<<<<<<< HEAD
    public function destroy(int $id)
    {
        $students = Student::find($id);
        $students ->delete();
        return redirect('show-data');
        
=======
    public function destroy(string $id)
    {
        //
>>>>>>> ae1127a9e6599e60f5873302b45061660f977fc1
    }
}
