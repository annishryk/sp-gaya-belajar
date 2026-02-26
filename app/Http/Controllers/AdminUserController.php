<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.users.index', [
            'users' => User::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.users.create', [
            'users' => User::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name'              => 'required',
            'username'          => 'required',
            'email'             => 'required|email|unique:users',
            'email_verified_at' => 'required',
            'password'          => 'required|min:8',
            'is_admin'          => 'required'
        ]);

        $user = User::create([
            'name'=>$validatedData['name'],
            'username'=>$validatedData['username'],
            'email' => $validatedData['email'],
            'email_verified_at' => $validatedData['email_verified_at'],
            'password' =>bcrypt($validatedData['password']),
            'is_admin' => $validatedData['is_admin']
        ]);

        if($user)
        {
            return redirect('/dashboard/users')->with('success', 'New user has been added!');
        }else
        {
            return redirect('/dashboard/users')->with('error', 'New user failed to add!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('dashboard.users.show', [
            'user' =>$user
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('dashboard.users.edit', [
            'user' => $user,
            'users' => User::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $rules = [
            'name'              => 'required',
            'username'          => 'required',
            'email'             => 'required|email',
            'email_verified_at' => 'required',
            'password'          => 'required|min:8',
            'is_admin'          => 'required'
        ];

        $validatedData = $request->validate($rules);


        $user = User::where('id', $user->id)
            ->update([
                'name'=>$validatedData['name'],
                'username'=>$validatedData['username'],
                'email' => $validatedData['email'],
                'email_verified_at' => $validatedData['email_verified_at'],
                'password' =>bcrypt($validatedData['password']),
                'is_admin' => $validatedData['is_admin']
            ]);

        if($user)
        {
            return redirect('/dashboard/users')->with('success', 'New user has been updated!');
        }else
        {
            return redirect('/dashboard/users')->with('error', 'New user failed to update!');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        User::destroy($user->id);
        return redirect('/dashboard/users')->with('success', 'User has been deleted!');
    }
}
