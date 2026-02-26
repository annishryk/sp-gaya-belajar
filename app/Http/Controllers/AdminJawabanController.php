<?php

namespace App\Http\Controllers;

use App\Models\Jawaban;
use App\Models\Category;
use App\Models\Pertanyaan;
use Illuminate\Http\Request;

class AdminJawabanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.answers.index', [
            'answers' => Jawaban::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.answers.create', [
            // 'answers' => Jawaban::all(),
            'categories' => Category::all(),
            'questions' => Pertanyaan::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'pertanyaan_id' => 'required',
            'category_id' => 'required',
            'teks' => 'required',
            'nilai_cf' => 'required'
       ]);

        Jawaban::create($validatedData);

        return redirect('/dashboard/answers')->with('success', 'New answer has been added!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Jawaban $answer)
    {
        return view('dashboard.answers.show', [
            'answer' => $answer
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jawaban $answer)
    {
        return view('dashboard.answers.edit', [
            'answer' => $answer,
            'categories' => Category::all(),
            'questions' => Pertanyaan::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Jawaban $answer)
    {
        $rules = [
            'pertanyaan_id' => 'required',
            'category_id' => 'required',
            'teks' => 'required',
            'nilai_cf' => 'required'
        ];

       $validatedData = $request->validate($rules);

        Jawaban::where('id', $answer->id)
                ->update($validatedData);

        return redirect('/dashboard/answers')->with('success', 'New answer has been updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Jawaban $answer)
    {
        Jawaban::destroy($answer->id);
        return redirect('/dashboard/answers')->with('success', 'Answer  has been deleted!');
    }
}
