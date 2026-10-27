<?php

use App\Models\User;
use App\Modules\Common\Audit\ActorContextFactory;
use Illuminate\Http\Request;

it('builds actor context from a request and actor', function () {
    $request = Request::create('/erp', 'GET', server: [
        'REMOTE_ADDR' => '10.0.0.12',
        'HTTP_USER_AGENT' => 'Pest Browser',
        'HTTP_X_REQUEST_ID' => 'req-123',
    ]);

    $user = new User;
    $user->id = 77;

    $context = (new ActorContextFactory)->fromRequest($request, $user);

    expect($context->toArray())->toBe([
        'actor_id' => 77,
        'actor_type' => User::class,
        'ip_address' => '10.0.0.12',
        'user_agent' => 'Pest Browser',
        'request_id' => 'req-123',
    ]);
});
