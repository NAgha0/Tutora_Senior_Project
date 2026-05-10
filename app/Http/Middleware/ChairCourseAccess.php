<?php

namespace App\Http\Middleware;

use App\Models\Course;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ChairCourseAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        if (!$user) abort(403);

        // Must be chair
        if (!$user->isChair()) {
            abort(403, 'Only chairpersons can do this');
        }

        // Only enforce course ownership if the route has a {course} param
        $courseParam = $request->route('course');

        if ($courseParam) {
            $course = $courseParam instanceof Course
                ? $courseParam->loadMissing('department')
                : Course::with('department')->findOrFail($courseParam);

            if ((int) Auth::id() !== (int) $course->department->chair_user_id) {
                abort(403, 'Unauthorized access');
            }
        }
        return $next($request);
    }
}
