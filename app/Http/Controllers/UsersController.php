<?php

namespace App\Http\Controllers;

use App\Models\User; // ✅ make sure this exists
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UsersController extends Controller
{
    public function index()
    {
        $userRole = Auth::user()->role;
        $users = User::paginate(10);

        return view('users.index', compact('userRole', 'users'));
    }

    public function edit(int $id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, int $id)
    {
        $user = User::findOrFail($id);

        // Validate form inputs
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,user',
        ]);

        // Update user details
        $user->update($validated);

        return redirect()->route('user.index')->with('success', 'User updated successfully.');
    }

        public function destroy($id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return redirect()->route('user.index')->with('success', 'User deleted successfully.');
    }
}

