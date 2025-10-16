<?php

namespace App\Http\Controllers\User;

use App\Services\User\ScanService;
use App\Http\Controllers\Controller;
use App\Http\Resources\User\Detail\ScanDetailResource;

class UserScanController extends Controller
{
    protected $qrService;

    public function __construct(ScanService $qrService)
    {
        $this->qrService = $qrService;
        $this->middleware(['permission:get qr code user'], ['only' => ['get']]);
        $this->middleware(['permission:create qr code user'], ['only' => ['store']]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(string $uuid, string $code)
    {
        $qr = $this->qrService->storeQr($uuid, $code, []);

        return $this->qrService->success(new ScanDetailResource($qr), 200);
    }

    /**
     * Display the specified resource.
     */
    public function get(string $uuid, string $code)
    {
        $qr = $this->qrService->getCode($uuid, $code, ['participants', 'event', 'participants.session', 'participants.classes']);

        return $this->qrService->success(new ScanDetailResource($qr), 200);
    }
}
