<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();

        return view('user.index', ['users' => $users]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        $user = User::create([
            'name' => $request['name'],
            'email' => $request['email'],
            'password' => $request['password']
        ]);

        if($user)
        {
            return redirect()->route('user.index')->with('success', 'Usuário cadastrado com sucesso!');
        }
        else
        {
            return redirect()->route('user.index')->with('error', 'Não foi possível cadastrar o Usuário!');  
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('user.update', ['user' => $user]);
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user)
    {
        $atualiza = $user->update([
            'name' => $request['name'],
            'email' => $request['email'],
            'password' => $request['password']
        ]);

        if($atualiza)
        {
            return redirect()->route('user.index')->with('success', 'Dado(s) alterado(s) com sucesso!');
        }
        else
        {
            return redirect()->route('user.index')->with('error', 'Não foi possível alterar!');  
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $deletou = $user->delete();

        if($deletou)
        {
            return redirect()->route('user.index')->with('success', 'Usuário excluído com sucesso!');
        }
        else
        {
            return redirect()->route('user.index')->with('error', 'Não foi possível excluir o usuário!');  
        }
    }
}
