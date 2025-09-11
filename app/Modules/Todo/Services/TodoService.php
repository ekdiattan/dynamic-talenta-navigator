<?php

namespace App\Modules\Todo\Services;

use App\Modules\Todo\Repositories\TodoRepository;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use App\Modules\Todo\Exports\TodoExport;

class TodoService
{
    protected $repository;

    public function __construct(TodoRepository $repository)
    {
        $this->repository = $repository;
    }

    public function index()
    {
        return $this->repository->all();
    }

    public function store($request)
    {
        return $this->repository->create($request->all());
    }

    public function show($id)
    {
        return $this->repository->find($id);
    }

    public function update($request, $id)
    {
        $this->repository->update($request->all(), $id);

        return $this->repository->find($id);
    }

    public function destroy($id)
    {
        return $this->repository->delete($id);
    }

    public function chart($request)
    {
        switch ($request->type) {
            case 'status':
                return ['status_summary' => $this->repository->groupByStatus()];
                break;
            case 'priority':
                return ['priority_summary' => $this->repository->groupByPriority()];
            case 'assignee':
                return ['assignee_summary' => $this->repository->groupByAssignee()];
                break;
            default:
                return $this->repository->all();
                break;
        }
    }

    public function export($request)
    {
        $filters = $request->only([
            'title',
            'assignee',
            'start',
            'end',
            'min',
            'max',
            'status',
            'priority'
        ]);

        $fileName = 'todos_report_' . time() . '.xlsx';
        $filePath = 'exports/' . $fileName;
        
        Excel::store(new TodoExport($filters), $filePath, 'minio');

        $downloadUrl = Storage::disk('minio')->temporaryUrl(
            $filePath,
            now()->addMinutes(30)
        );

        return [
            'download_url' => $downloadUrl
        ];
    }
}
