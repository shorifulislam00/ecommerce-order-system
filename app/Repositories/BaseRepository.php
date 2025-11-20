<?php

namespace App\Repositories;

use App\Contracts\RepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class BaseRepository implements RepositoryInterface
{
    protected Model $model;

    protected array $with = [];

    public function all(array $columns = ['*'])
    {
        return $this->model->with($this->with)->get($columns);
    }

    public function find($id, array $columns = ['*'])
    {
        return $this->model->with($this->with)->find($id, $columns);
    }

    public function findOrFail($id, array $columns = ['*'])
    {
        return $this->model->with($this->with)->findOrFail($id, $columns);
    }

    public function firstWhere(array $conditions, array $columns = ['*'])
    {
        return $this->model->with($this->with)->where($conditions)->first($columns);
    }

    public function getWhere(array $conditions, array $columns = ['*'])
    {
        return $this->model->with($this->with)->where($conditions)->get($columns);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update($id, array $data)
    {
        $record = $this->findOrFail($id);
        $record->update($data);
        return $record;
    }

    public function delete($id)
    {
        $record = $this->findOrFail($id);
        return $record->delete();
    }

    public function paginate($perPage = 15, array $columns = ['*']): LengthAwarePaginator
    {
        return $this->model->with($this->with)->paginate($perPage, $columns);
    }

    public function with(array $relations): self
    {
        $this->with = $relations;
        return $this;
    }

    protected function query(): Builder
    {
        return $this->model->with($this->with);
    }
}