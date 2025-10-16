<?php

namespace App\Http\Controllers\User;

use App\Models\Event;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\User\UserIncomeService;

class UserIncomeController extends Controller
{
    protected $incomeService;

    public function __construct(UserIncomeService $incomeService)
    {
        $this->incomeService = $incomeService;
        $this->middleware(['permission:get income user'], ['only' => ['income']]);
    }

    public function income(Request $request, string $uuid)
    {
        $type = $request->input('type') ?? 'classes';
        $sort = $request->input('sort') ?? 'desc';
        $result = Event::where('uuid', $uuid)->first();

        $this->incomeService->handleResourceNotExist($result);

        $sessions = $this->incomeService->getIncome($uuid, $type, $sort, ['classes']);

        return response()->json([
            'status' => 200,
            'success' => true,
            'message' => 'Successfully',
            'data' => $sessions
        ]);
    }
}
