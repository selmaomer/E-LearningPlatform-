<?php

namespace App\Http\Controllers;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class HomeController extends Controller
{
    /**
     * Home Page
     */
    public function index()
    {
        $courses = Course::with('instructor')
            ->where('status', 'published')
            ->latest()
            ->take(8)
            ->get();

        return view('home', compact('courses'));
    }

    /**
     * About Page
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Courses Page
     */
    public function courses()
    {
        $courses = Course::with(['instructor', 'category'])
            ->where('status', 'published')
            ->latest()
            ->paginate(12);

        return view('courses.index', compact('courses'));
    }

    /**
     * Contact Page
     */
    public function contact()
    {
        return view('contact');
    }

    /**
     * Handle Contact Form Submission
     */
    public function sendContact(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        Mail::raw($validated['message'], function ($mail) use ($validated) {
            $mail->to(config('mail.from.address'))
                ->subject('New Contact Message')
                ->replyTo($validated['email'], $validated['name']);
        });

        return back()->with('success', 'Your message has been sent successfully.');
    }

    
     //* Dashboard Redirect After Login
   public function dashboard()
    {
        $user = Auth::user();

        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'instructor':
                return redirect()->route('instructor.dashboard');
            case 'student':
                return redirect()->route('student.dashboard');
            default:
                abort(403, 'Unauthorized');
        }
    }

    
    
  
}
