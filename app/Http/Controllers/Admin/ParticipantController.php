<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ParticipantAdminExportCsv;
use App\Services\Admin\ParticipantService;
use App\Http\Resources\Admin\Index\ParticipantResource;
use App\Http\Requests\Admin\Index\IndexParticipantRequest;

class ParticipantController extends Controller
{
    protected $participantService;

    public function __construct(ParticipantService $participantService)
    {
        $this->participantService = $participantService;
        $this->middleware(['permission:index participant'], ['only' => ['index']]);
        $this->middleware(['permission:export participant'], ['only' => ['export']]);
        $this->middleware(['permission:delete participant'], ['only' => ['delete']]);
        $this->middleware(['permission:restore participant'], ['only' => ['restore']]);
        $this->middleware(['permission:resend participant email'], ['only' => ['resendEmail']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(IndexParticipantRequest $request, string $uuid)
    {
        $data = $request->validated();

        $participants = $this->participantService->searchParticipant($data['search'] ?? null, $uuid, ['classes', 'session', 'eventVoucher', 'eventTransaction', 'eventTransaction.transactions'], $data['session_id'] ?? null, $data['class_id'] ?? null, $data['check_in'] ?? null, $data['free'] ?? null);

        return $this->participantService->successPaginate(ParticipantResource::collection($participants), 200, 'Successfully');
    }

    /**
     * Display a listing of the resource.
     */
    public function export(string $uuid, IndexParticipantRequest $request)
    {
        $data = $request->validated();

        return Excel::download(new ParticipantAdminExportCsv($data['search'] ?? null, $uuid, ['classes', 'session', 'eventVoucher', 'eventTransaction', 'eventTransaction.transactions'], $data['session_id'] ?? null, $data['class_id'] ?? null, $data['check_in'] ?? null, $data['free'] ?? null), 'Participants.xlsx', \Maatwebsite\Excel\Excel::XLSX);

        return $this->participantService->success('', 200, 'File has been created successfully.');
    }

    /**
     * Display a listing of the resource.
     */
    public function resendEmail(Request $request, string $uuid, string $uuidParticipant)
    {
        $email = $request->input('email');

        $participants = $this->participantService->resendEmail($email, $uuid, $uuidParticipant);

        return $this->participantService->success(new ParticipantResource($participants), 200, 'Successfully');
    }

    /**
     * Display a listing of the resource.
     */
    public function delete(string $uuid, string $uuidParticipant)
    {
        $participants = $this->participantService->deleteParticipant($uuid, $uuidParticipant);

        return $this->participantService->success(new ParticipantResource($participants), 200, 'Successfully');
    }

    /**
     * Display a listing of the resource.
     */
    public function restore(string $uuid, string $uuidParticipant)
    {
        $participants = $this->participantService->restoreParticipant($uuid, $uuidParticipant);

        return $this->participantService->success(new ParticipantResource($participants), 200, 'Successfully');
    }
}
