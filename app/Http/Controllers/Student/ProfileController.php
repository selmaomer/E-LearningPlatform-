<?php

namespace App\Http\Controllers\Student;

use App\Models\User;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use App\Models\LessonProgress;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateProfileRequest;

class ProfileController extends Controller
{
    /**
     * Show student profile
     */
    public function show()
    {
        $user = Auth::user();

        $enrolledCourses = Enrollment::where('user_id', $user->id)->count();

        $completedCourses = LessonProgress::join('lessons', 'lesson_progress.lesson_id', '=', 'lessons.id')
            ->join('sections', 'lessons.section_id', '=', 'sections.id')
            ->where('lesson_progress.user_id', $user->id)
            ->whereNotNull('lesson_progress.completed_at')
            ->distinct('sections.course_id')
            ->count('sections.course_id');

        return view('student.profile.show', compact(
            'user',
            'enrolledCourses',
            'completedCourses'
        ));
    }

    /**
     * Edit student profile
     */
    public function edit()
    {
        $user = Auth::user();

        return view('student.profile.edit', compact('user'));
    }

    /**
     * Update student profile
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
        ->route('student.profile.show')
        ->with('success', 'Profile updated successfully!');
}

 public function showPasswordForm()
    {
        $user = Auth::user(); // get the logged-in user
        return view('student.profile.password', compact('user'));
    }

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
            ->route('student.profile.show')
            ->with('success', 'Password changed successfully.');
    }
}
