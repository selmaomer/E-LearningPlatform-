<?php

namespace App\Http\Controllers\Instructor;

use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateProfileRequest;

class ProfileController extends Controller
{


    /**
     * Show instructor profile
     */
    public function show()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Total courses created by instructor
        $totalCourses = Course::where('instructor_id', $user->id)->count();

        // Total students enrolled in instructor courses
        $totalStudents = Enrollment::whereIn(
            'course_id',
            Course::where('instructor_id', $user->id)->pluck('id')
        )->distinct('user_id')->count('user_id');

        return view('instructor.profile.show', compact(
            'user',
            'totalCourses',
            'totalStudents'
        ));
    }

    /**
     * Edit instructor profile
     */
    public function edit()
    {
        $user = Auth::user();
        return view('instructor.profile.edit', compact('user'));
    }

    /**
     * Update instructor profile
     */
    public function update(UpdateProfileRequest $request)
    {
     /** @var \App\Models\User $user */
        $user = Auth::user();

        $data = $request->validated();

        if ($request->hasFile('profile_picture')) {
            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            $data['profile_picture'] = $request->file('profile_picture')
                ->store('profiles', 'public');
        }

        $user->update($data);

        return redirect()
            ->route('instructor.profile.show')
            ->with('success', 'Profile updated successfully!');
    }

    /**
     * Show change password form
     */
    public function showPasswordForm()
    {
        $user = Auth::user();
        return view('instructor.profile.password', compact('user'));
    }

    /**
     * Update instructor password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:8|confirmed',
        ]);
   /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Current password is incorrect',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return redirect()
            ->route('instructor.profile.show')
            ->with('success', 'Password changed successfully.');
    }
}
