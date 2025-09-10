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
    
}