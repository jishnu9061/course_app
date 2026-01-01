<?php

namespace App\Services;

use App\Models\Course;

use Illuminate\Database\Eloquent\Collection;

class CourseService
{
    /**
     * Get all courses
     *
     * @return Collection
     */
    public function getAllCourses()
    {
        return Course::select('id', 'title', 'price', 'description')->get();
    }
}
