<?php

namespace App\Modules\Common\Audit;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActorContextFactory
{
    public function current(?Request $request = null): ActorContext
    {
        /** @var Authenticatable|null $user */
        $user = Auth::user();

        return $this->fromRequest($request ?? request(), $user);
    }

    public function fromRequest(Request $request, ?Authenticatable $user = null): ActorContext
    {
        return new ActorContext(
            actorId: $user?->getAuthIdentifier() !== null ? (int) $user->getAuthIdentifier() : null,
            actorType: $user ? $user::class : null,
            ipAddress: $request->ip(),
            userAgent: $request->userAgent(),
            requestId: $request->headers->get('X-Request-Id'),
        );
    }
}
