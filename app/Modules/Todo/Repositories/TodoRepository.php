<?php

namespace App\Modules\Todo\Repositories;

use App\Modules\Todo\Models\Todo;

class TodoRepository
{
    protected $model;

    public function __construct(Todo $model)
    {
        $this->model = $model;
    }

    public function all()
    {
        return $this->model->all();
    }

    public function create($data)
    {
        return $this->model->create($data);
    }

    public function find($id)
    {
        return $this->model->findOrFail($id);
    }

    public function update($data, $id)
    {
        return $this->model->findOrFail($id)->update($data);
    }

    public function delete($id)
    {
        return $this->model->findOrFail($id)->delete();
    }

    public function groupByStatus()
    {
        return $this->model
            ->select('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();
    }

    public function groupByPriority()
    {
        return $this->model
            ->selectRaw('priority, count(*) as total')
            ->groupBy('priority')
            ->pluck('total', 'priority')
            ->all();
    }

    public function groupByAssignee(): array
    {
        return $this->model
            ->get()
            ->groupBy('assignee')
            ->map(function ($todos) {
                return [
                    'total_todos' => $todos->count(),
                    'total_pending_todos' => $todos->where('status', 'pending')->count(),
                    'total_timetracked_completed_todos' => $todos->where('status', 'completed')->sum('time_tracked'),
                ];
            })
            ->all();
    }
}
