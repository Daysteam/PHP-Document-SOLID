<?php

namespace App\Contracts\Interfaces;

use App\Models\Siswa;

interface SiswaRepositoryInterface {
    public function getAll();

    public function store(array $data);

    public function show(string $id);

    public function update(array $data, string $id);

    public function delete(string $id);
}