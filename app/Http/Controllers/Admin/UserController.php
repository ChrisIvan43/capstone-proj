<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\ActivityLog;


class UserController extends Controller
{
    public function index(Request $request)
{
    $search = $request->search;

    $users = User::when($search, function($query) use ($search){

        $query->where('name','like',"%{$search}%")
              ->orWhere('email','like',"%{$search}%");

    })->latest()->paginate(10);

    return view('admin.users.index', compact('users'));
}

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:8',
        'role' => 'required',
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role,
    ]);

    ActivityLog::create([
        'user' => auth()->user()->name,
        'action' => 'Created User',
    ]);

    return redirect()->route('admin.users');
}

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'=>'required',
            'email'=>'required|email',
            'role'=>'required'
        ]);

        $user->update([
            'name'=>$request->name,
            'email'=>$request->email,
            'role'=>$request->role
        ]);

        ActivityLog::create([
        'user' => auth()->user()->name,
        'action' => 'Updated User'
    ]);

        return redirect()->route('admin.users');
    }

    public function destroy(User $user)
    {
        $user->delete();

        ActivityLog::create([
        'user' => auth()->user()->name,
        'action' => 'Deleted User'
    ]);

        return redirect()->route('admin.users');
    }
}
