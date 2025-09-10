<?php

namespace App\Modules\Todo\Controllers;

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

            return $this->successResponse(
                TodoResource::collection($todo),
                'Todo retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse(
                $e->getMessage(),
                $e->getCode() ?: 400
            );
        }
    }

    public function store(CreateTodoRequest $request)
    {
        try {

            DB::beginTransaction();
            $todo = $this->service->store($request);
        } catch (\Exception $e) {
            DB::rollBack();

            return $this->errorResponse(
                $e->getMessage(),
                $e->getCode() ?: 400
            );
        }

        DB::commit();
        return $this->successResponse(
            new TodoResource($todo),
            'Todo created successfully',
            201
        );
    }

    public function show($id)
    {
        try {

            $todo = $this->service->show($id);
        } catch (\Exception $e) {

            if ($e->getCode() === 404) {
                return $this->notFoundResponse($e->getMessage());
            }

            return $this->errorResponse(
                $e->getMessage(),
                $e->getCode() ?: 400
            );
        }

        return $this->successResponse(
            new TodoResource($todo),
            'Todo retrieved successfully'
        );
    }

    public function update($id, UpdateTodoRequest $request)
    {
        try {

            $todo = $this->service->update($request, $id);
        } catch (\Exception $e) {
            if ($e->getCode() === 404) {
                return $this->notFoundResponse($e->getMessage());
            }
            return $this->errorResponse(
                $e->getMessage(),
                $e->getCode() ?: 400
            );
        }

        return $this->successResponse(
            new TodoResource($todo),
            'Todo updated successfully'
        );
    }

    public function destroy($id)
    {
        try {
            $this->service->destroy($id);
        } catch (\Exception $e) {
            if ($e->getCode() === 404) {
                return $this->notFoundResponse($e->getMessage());
            }
            return $this->errorResponse(
                $e->getMessage(),
                $e->getCode() ?: 400
            );
        }

        return $this->successResponse(
            null,
            'Todo deleted successfully'
        );
    }
}
