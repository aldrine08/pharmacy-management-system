<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasPermission
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$permissions
    ): Response {

        $user = $request->user();

        if (!$user) {
            abort(401);
        }

        if (empty($permissions)) {
            abort(403, 'No permission was specified.');
        }

        // A user only needs one of the listed permissions.
        foreach ($permissions as $permission) {

            if ($user->hasPermission($permission)) {
                return $next($request);
            }
        }

        abort(403, 'You do not have the required permission.');
    }
}