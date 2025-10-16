<?php

namespace App\Http\Controllers\Company;

use App\Services\Company\CompanyScanService;
use App\Http\Controllers\Controller;
use App\Http\Resources\Company\Detail\DetailScanResource;

class CompanyScanController extends Controller
{
    protected $companyScanService;

    public function __construct(CompanyScanService $companyScanService)
    {
        $this->companyScanService = $companyScanService;
        $this->middleware(['permission:get qr code company'], ['only' => ['get']]);
        $this->middleware(['permission:create qr code company'], ['only' => ['store']]);
    }

    /**
     * Display the specified resource.
     */
    public function get(string $uuid, string $code)
    {
        $qr = $this->companyScanService->getCode($uuid, $code, ['participants', 'event', 'participants.session', 'participants.classes']);

        return $this->companyScanService->success(new DetailScanResource($qr), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(string $uuid, string $code)
    {
        $qr = $this->companyScanService->storeQr($uuid, $code, ['participants', 'event', 'participants.session', 'participants.classes']);

        return $this->companyScanService->success(new DetailScanResource($qr), 200);
    }
}
