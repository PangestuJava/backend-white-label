<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ParticipantExportCsv;
use App\Services\User\UserParticipantService;
use App\Http\Requests\User\Index\IndexParticipantRequest;
use App\Http\Resources\User\Index\UserParticipantResource;

class UserParticipantController extends Controller
{
    protected $participantService;

    public function __construct(UserParticipantService $participantService)
    {
        $this->participantService = $participantService;
        $this->middleware(['permission:index participant user'], ['only' => ['index']]);
        $this->middleware(['permission:export participant user'], ['only' => ['export']]);
        $this->middleware(['permission:delete participant user'], ['only' => ['delete']]);
        $this->middleware(['permission:restore participant user'], ['only' => ['restore']]);
        $this->middleware(['permission:resend participant email user'], ['only' => ['resendEmail']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(IndexParticipantRequest $request, string $uuid)
    {
        $data = $request->validated();

        $participantsQuery = $this->participantService->searchParticipant($data['search'] ?? null, $uuid, ['classes', 'session', 'eventVoucher', 'eventTransaction', 'eventTransaction.transactions'], $data['session_id'] ?? null, $data['class_id'] ?? null, $data['check_in'] ?? null);

        $participants = $participantsQuery;

        return $this->participantService->successPaginate(UserParticipantResource::collection($participants), 200, 'Successfully');
    }


    /**
     * Display a listing of the resource.
     */
    public function export(string $uuid, IndexParticipantRequest $request)
    {
        $data = $request->validated();

        return Excel::download(new ParticipantExportCsv($data['search'] ?? null, $uuid, ['classes', 'session', 'eventVoucher', 'eventTransaction', 'eventTransaction.transactions'], $data['session_id'] ?? null, $data['class_id'] ?? null, $data['check_in'] ?? null, $data['free'] ?? null), 'Participants.xlsx', \Maatwebsite\Excel\Excel::XLSX);

        return $this->participantService->success('', 200, 'File has been created successfully.');
    }

    /**
     * Display a listing of the resource.
     */
    public function resendEmail(Request $request, string $uuid, string $uuidParticipant)
    {
        $email = $request->input('email');

        $participants = $this->participantService->resendEmail($email, $uuid, $uuidParticipant);

        return $this->participantService->success(new UserParticipantResource($participants), 200, 'Successfully');
    }

    /**
     * Display a listing of the resource.
     */
    public function delete(string $uuid, string $uuidParticipant)
    {
        $participants = $this->participantService->deleteParticipant($uuid, $uuidParticipant);

        return $this->participantService->success(new UserParticipantResource($participants), 200, 'Successfully');
    }

    /**
     * Display a listing of the resource.
     */
    public function restore(string $uuid, string $uuidParticipant)
    {
        $participants = $this->participantService->restoreParticipant($uuid, $uuidParticipant);

        return $this->participantService->success(new UserParticipantResource($participants), 200, 'Successfully');
    }
}
