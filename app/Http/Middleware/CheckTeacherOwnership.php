<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckTeacherOwnership
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $model): Response
    {
        /* $user = $request->user();
        $id = $request->route($model);

        $modelClass = "App\\Models\\" . ucfirst($model);
        $resource = $modelClass::findOrFail($id);

        if ($resource->teacher_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this resource'
            ], 403);
        } */

        return $next($request);
    }
}
