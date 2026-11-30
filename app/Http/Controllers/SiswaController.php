<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSiswaRequest;
use App\Http\Requests\UpdateSiswaRequest;
use App\Models\Siswa;
use App\Services\SiswaService;

class SiswaController extends Controller
{
    public function __construct(private SiswaService $siswa_service){}

    public function index(){
        $siswa = $this->siswa_service->getAll();

        return response()->json([
            'success' => true,
            'code' => 200,
            'message' => 'Berhasil mengambil data siswa',
            'data' => $siswa
        ],200);
    }

    public function store(StoreSiswaRequest $request){
        $validated = $request->validated();

        $siswa = $this->siswa_service->store($validated);

        return response()->json([
            'success' => true,
            'code' => 201,
            'message' => 'Berhasil Membuat data siswa',
            'data' => $siswa
        ],201);
    }

    public function show(string $id)
    {   
        $siswa = $this->siswa_service->show($id);

        return response()->json([
            'success' => true,
            'code' => 200,
            'message' => 'Berhasil mengambil data siswa',
            'data' => $siswa
        ]);
    }

    public function update(UpdateSiswaRequest $request,string $id)
    {   
        $validated = $request->validated();
        $siswa = $this->siswa_service->update($validated,$id);

        return response()->json([
            'success' => true,
            'code' => 200,
            'message' => 'Berhasil mengupdate data siswa',
            'data' => $siswa
        ]);
    }

    public function destroy(string $id)
    {   
        $this->siswa_service->delete($id);

        return response()->json([
            'success' => true,
            'code' => 200,
            'message' => 'Berhasil menghapus data siswa'
        ]);
    }
}
