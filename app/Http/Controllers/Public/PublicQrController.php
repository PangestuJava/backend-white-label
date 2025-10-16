<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Public\PublicQrService;
use App\Http\Resources\User\Detail\QrDetailResource;
use App\Http\Resources\Public\Index\ScanPublicDetailResource;

class PublicQrController extends Controller
{
    protected $qrService;

    public function __construct(PublicQrService $qrService)
    {
        $this->qrService = $qrService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(string $uuid)
    {
        $qr = $this->qrService->qrPublic($uuid, ['participants', 'event', 'participants.session', 'participants.classes']);

        return $this->qrService->success(new QrDetailResource($qr), 200);
    }

    /**
     * Display the specified resource.
     */
    public function get(string $uuid, string $code)
    {
        $qr = $this->qrService->getPublic($uuid, $code, ['participants', 'event', 'participants.session', 'participants.classes']);

        return $this->qrService->success(new ScanPublicDetailResource($qr), 200);
    }
}
