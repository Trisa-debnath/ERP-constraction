<?php

namespace App\Http\Controllers\Backend\Documents;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Documents\StoreDigitalSignatureRequest;
use App\Modules\Documents\Services\DigitalSignatureService;

class DigitalSignatureController extends Controller
{
    public function __construct(private readonly DigitalSignatureService $digitalSignatureService) {}

    public function store(StoreDigitalSignatureRequest $request)
    {
        $signature = $this->digitalSignatureService->store(
            $request->validated(),
            $request->user(),
            $request
        );

        activity()
            ->causedBy($request->user())
            ->performedOn($signature->signable)
            ->event('signature-recorded')
            ->withProperties(['digital_signature_id' => $signature->id])
            ->log('Recorded digital signature');

        return back()->withSuccess(__('Digital signature recorded successfully.'));
    }
}
