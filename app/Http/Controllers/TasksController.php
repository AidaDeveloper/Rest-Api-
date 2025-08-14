<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTasksRequest;
use App\Http\Requests\UpdateTasksRequest;
use App\Models\Tasks;
use App\Interfaces\TasksRepositoryInterface;
use App\Classes\ApiResponseClass;
use App\Http\Resources\TasksResource;
use Illuminate\Support\Facades\DB;

class TasksController extends Controller
{


    private TasksRepositoryInterface $tasksRepositoryInterface;


    public function __construct(TasksRepositoryInterface $tasksRepositoryInterface)
    {
        $this->tasksRepositoryInterface = $tasksRepositoryInterface;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = $this->tasksRepositoryInterface->index();
        return ApiResponseClass::sendResponse(TasksResource::collection($data),'',200);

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
    public function store(StoreTasksRequest $request)
    {
        $details =[
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
        ];
        DB::beginTransaction();
        try{
            $task = $this->tasksRepositoryInterface->store($details);

            DB::commit();
            return ApiResponseClass::sendResponse(new TasksResource($task),'Task Create Successful',201);

        }catch(\Exception $ex){
            return ApiResponseClass::rollback($ex);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $product = $this->tasksRepositoryInterface->getById($id);

        return ApiResponseClass::sendResponse(new TasksResource($product),'',200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tasks $tasks)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTasksRequest $request, $id)
    {
        $updateDetails =[
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
        ];
        DB::beginTransaction();
        try{
            $task = $this->tasksRepositoryInterface->update($updateDetails,$id);

            DB::commit();
            return ApiResponseClass::sendResponse('Task Update Successful','',201);

        }catch(\Exception $ex){
            return ApiResponseClass::rollback($ex);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $this->tasksRepositoryInterface->delete($id);

        return ApiResponseClass::sendResponse('Task Delete Successful','',204);
    }
}
