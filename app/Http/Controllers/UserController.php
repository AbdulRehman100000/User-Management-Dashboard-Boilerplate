<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    
    public function index()
    {
    return view('users.index', [
        'users' => User::latest()->get(),
    ]);
    }

    
    public function create()
    {
        //
    }

    
    public function store(Request $request)
    {
        //
    }

    
    public function show(string $id)
    {
        //
    }

    
    public function edit(string $id)
    {
        $user = User::findOrFail($id);

        return view('users.edit', compact('user'));
    }

    
     public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        $user->update($validated);

        return redirect()
            ->route('dashboard')
            ->with('success', 'User updated successfully!');
    }

   
        public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        // Prevent users from deleting their own account here.
        if ($user->id === auth()->id()) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()
            ->route('dashboard')
            ->with('success', 'User deleted successfully!');
    }
}
