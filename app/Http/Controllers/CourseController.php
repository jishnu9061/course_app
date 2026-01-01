<?php

namespace App\Http\Controllers;

use App\Services\CourseService;

use Illuminate\View\View;

class CourseController extends Controller
{
    protected $courseService;

    public function __construct(CourseService $courseService)
    {
        $this->courseService = $courseService;
    }

    /**
     * Display a listing of the courses.
     */
    public function index(): View
    {
        $courses = $this->courseService->getAllCourses();

        return view('dashboard.index', compact('courses'));
    }
}
