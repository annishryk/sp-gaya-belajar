<?php

namespace App\Http\Controllers;

use App\Models\Pertanyaan;
use Illuminate\Http\Request;

class AdminPertanyaanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.questions.index', [
            'questions' => Pertanyaan::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.questions.create', [
            'questions' => Pertanyaan::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'teks' => 'required'
       ]);

       Pertanyaan::create($validatedData);

       return redirect('/dashboard/questions')->with('success', 'New question has been added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pertanyaan $question)
    {
        return view('dashboard.questions.edit', [
            'question' => $question
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pertanyaan $question)
    {
        $rules = [
            'teks' => 'required'
        ];

       $validatedData = $request->validate($rules);

        Pertanyaan::where('id', $question->id)
                ->update($validatedData);

        return redirect('/dashboard/questions')->with('success', 'New question has been updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pertanyaan $question)
    {
        Pertanyaan::destroy($question->id);
        return redirect('/dashboard/questions')->with('success', 'Question  has been deleted!');
    }
}
