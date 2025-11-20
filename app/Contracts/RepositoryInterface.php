<?php

namespace App\Contracts;

interface RepositoryInterface
{
    public function all(array $columns = ['*']);

    public function find($id, array $columns = ['*']);

    public function findOrFail($id, array $columns = ['*']);

    public function firstWhere(array $conditions, array $columns = ['*']);

    public function getWhere(array $conditions, array $columns = ['*']);

    public function create(array $data);

    public function update($id, array $data);

    public function delete($id);

    public function paginate($perPage = 15, array $columns = ['*']);

    public function with(array $relations);
}