<?php

declare(strict_types=1);

namespace App\Interfaces;

interface GameRepositoryInterface
{
    public function all();

    public function get($id);

    public function store(array $data);

    public function update($id, array $data);

    public function delete($id);
}
