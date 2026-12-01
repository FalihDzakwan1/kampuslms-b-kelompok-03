<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Course;
use App\Services\DashboardCacheService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan beranda / dashboard aplikasi.
     * Menggunakan statistik ter-cache dan eager loading agar bebas N+1.
     */
    public function index(Request $request)
    {
        $stats = DashboardCacheService::getGlobalStats();
        $user = $request->user();

        $courses = collect();
        $totalSks = 0;
        $upcomingAssignment = null;
        $activeAssignmentsCount = $stats['total_assignments'] ?? 0;

        if ($user) {
            if ($user->role === 'mahasiswa') {
                $enrolledQuery = $user->courses()
                    ->where('courses.status', 'active')
                    ->with('lecturer');

                $totalSks = (clone $enrolledQuery)->sum('courses.sks');
                $courses = $enrolledQuery->latest('courses.created_at')->take(3)->get();

                $courseIds = $user->courses()->pluck('courses.id');
                $activeAssignmentsQuery = Assignment::whereIn('course_id', $courseIds)
                    ->where('status', 'published')
                    ->where('due_at', '>=', now());

                $activeAssignmentsCount = (clone $activeAssignmentsQuery)->count();
                $upcomingAssignment = $activeAssignmentsQuery
                    ->with('course')
                    ->orderBy('due_at')
                    ->first();
            } elseif ($user->role === 'dosen') {
                $taughtQuery = Course::where('lecturer_id', $user->id)
                    ->where('status', 'active')
                    ->with('lecturer');

                $totalSks = (clone $taughtQuery)->sum('sks');
                $courses = $taughtQuery->latest()->take(3)->get();

                $courseIds = Course::where('lecturer_id', $user->id)->pluck('id');
                $activeAssignmentsQuery = Assignment::whereIn('course_id', $courseIds)
                    ->where('status', 'published')
                    ->where('due_at', '>=', now());

                $activeAssignmentsCount = (clone $activeAssignmentsQuery)->count();
                $upcomingAssignment = $activeAssignmentsQuery
                    ->with('course')
                    ->orderBy('due_at')
                    ->first();
            } else {
                $activeQuery = Course::where('status', 'active')->with('lecturer');
                $totalSks = (clone $activeQuery)->sum('sks');
                $courses = $activeQuery->latest()->take(3)->get();

                $upcomingAssignment = Assignment::where('status', 'published')
                    ->where('due_at', '>=', now())
                    ->with('course')
                    ->orderBy('due_at')
                    ->first();
            }
        }

        return view('dashboard', compact(
            'stats',
            'courses',
            'totalSks',
            'activeAssignmentsCount',
            'upcomingAssignment'
        ));
    }
}
