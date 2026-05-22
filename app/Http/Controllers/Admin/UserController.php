<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    
    public function index(Request $request)
    {
        $query = User::query();

       if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('role') && $request->role !== 'all') {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

       public function create()
    {
        return view('admin.users.create');
    }

   
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|min:3',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role'     => 'required|in:admin,instructor,student',
            'status'   => 'required|boolean',
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'],
            'status'   => $validated['status'],
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

   
    public function show(User $user)
    {
        $courses = null;

        if ($user->role === 'instructor') {
            $courses = Course::where('instructor_id', $user->id)
                ->withCount('enrollments')
                ->get();
        }

        if ($user->role === 'student') {
            $courses = Enrollment::where('user_id', $user->id)
                ->with('course')
                ->get();
        }

        return view('admin.users.show', compact('user', 'courses'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

   
    public function update(Request $request, User $user)
    {
        
        if (Auth::check() && Auth::id() === $user->id && $request->role !== 'admin') {
            return back()->withErrors([
                'role' => 'You cannot remove your own admin role.'
            ]);
        }

        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => [
                'required',
                'email',
                Rule::unique('users')->ignore($user->id),
            ],
            'role'   => 'required|in:admin,instructor,student',
            'status' => 'required|boolean',
        ]);

        $user->update($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
       
        if (Auth::check() && Auth::id() === $user->id) {
            return back()->withErrors('You cannot delete your own account.');
        }

       
        if ($user->role === 'instructor') {
            Course::where('instructor_id', $user->id)->delete();
          
        }

        if ($user->role === 'student') {
            Enrollment::where('user_id', $user->id)->delete();
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }
}
