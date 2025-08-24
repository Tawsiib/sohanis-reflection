<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    // create, store, show, edit, update methods are not typically needed for users in a simple admin panel
    public function create() { abort(404); }
    public function store(Request $request) { abort(404); }
    public function show(User $user) { abort(404); }
    public function edit(User $user) { abort(404); }
    public function update(Request $request, User $user) { abort(404); }
}