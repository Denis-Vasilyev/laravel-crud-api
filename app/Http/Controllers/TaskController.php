<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Interfaces\TaskRepositoryInterface;
use App\Classes\ApiResponseClass;
use App\Http\Resources\TaskResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TaskController extends Controller
{

    private TaskRepositoryInterface $taskRepositoryInterface;

    public function __construct(TaskRepositoryInterface $taskRepositoryInterface)
    {
        $this->taskRepositoryInterface = $taskRepositoryInterface;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = $this->taskRepositoryInterface->index();

        return ApiResponseClass::sendResponse(TaskResource::collection($data),'',200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        $details = [
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
        ];


        DB::beginTransaction();

        try {

            $task = $this->taskRepositoryInterface->store($details);

            Log::info("Task created with id {$task->id}");

            DB::commit();

            return ApiResponseClass::sendResponse(new TaskResource($task), 'Task Create Successful', 201);

        } catch (\Exception $ex) {
            ApiResponseClass::rollback($ex);

            return ApiResponseClass::sendResponse('Task Create Failed','',500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $task = $this->taskRepositoryInterface->getById($id);

        return ApiResponseClass::sendResponse(new TaskResource($task),'',200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, $id)
    {
        $updateDetails = [
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status
        ];

        DB::beginTransaction();

        try {
            $this->taskRepositoryInterface->update($updateDetails, $id);

            DB::commit();

            return ApiResponseClass::sendResponse('Task Update Successful', '', 201);

        } catch (\Exception $ex) {
            ApiResponseClass::rollback($ex);

            return ApiResponseClass::sendResponse('Task Update Failed','',500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $this->taskRepositoryInterface->delete($id);

        return ApiResponseClass::sendResponse('Task Delete Successful','',204);
    }
}
