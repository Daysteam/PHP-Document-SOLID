<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\SiswaRepositoryInterface;
use App\Models\Siswa;

class SiswaRepository implements SiswaRepositoryInterface{

    protected function getByid(string $id)
    {
        return Siswa::findOrFail($id);
    }

    public function getAll(){
        $siswa = Siswa::all();
        return $siswa;
    }

    public function store(array $data){
        $siswa = Siswa::create($data);

        return $siswa;
    }

    public function show(string $id)
    {
        return $this->getByid($id);
    }

    public function update(array $data, string $id)
    {
        $siswa = $this->getByid($id);

        $siswa->update($data);

        return $siswa;
    }

    public function delete(string $id)
    {
        $siswa = $this->getByid($id);

        return $siswa->delete();
    }
}