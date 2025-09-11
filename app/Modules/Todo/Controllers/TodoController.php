<?php

namespace App\Modules\Todo\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Modules\Todo\Services\TodoService;
use App\Modules\Todo\Resources\TodoResource;
use App\Modules\Todo\Requests\CreateTodoRequest;
use App\Modules\Todo\Requests\UpdateTodoRequest;

class TodoController extends Controller
{
    protected $service;

    public function __construct(TodoService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        try {

            $todo = $this->service->index();

        } catch (\Exception $e) {

            return $this->errorResponse($e->getMessage());
        }

        return $this->successResponse(TodoResource::collection($todo));
    }

    public function store(CreateTodoRequest $request)
    {
        try {

            DB::beginTransaction();
            $todo = $this->service->store($request);

        } catch (\Exception $e) {

            DB::rollBack();
            return $this->errorResponse($e->getMessage());
        }

        DB::commit();
        return $this->successResponse(new TodoResource($todo));
    }

    public function show($id)
    {
        try {

            $todo = $this->service->show($id);

        } catch (\Exception $e) {

            return $this->errorResponse($e->getMessage());
        }

        return $this->successResponse(new TodoResource($todo));
    }

    public function update($id, UpdateTodoRequest $request)
    {
        try {

            $todo = $this->service->update($request, $id);

        } catch (\Exception $e) {

            return $this->errorResponse($e->getMessage());
        }

        return $this->successResponse(new TodoResource($todo));
    }

    public function destroy($id)
    {
        try {

            $this->service->destroy($id);

        } catch (\Exception $e) {

            return $this->errorResponse($e->getMessage());
        }

        return $this->successResponse(new TodoResource($id));
    }

    public function export(Request $request)
    {

        $data = $this->service->export($request);

        return $this->successResponse($data);
    }

    public function chart(Request $request)
    {
        try {

            $data = $this->service->chart($request);

        } catch (\Exception $e) {

            return $this->errorResponse($e->getMessage());
        }

        return $this->successResponse($data);
    }
}
