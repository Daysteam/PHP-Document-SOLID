<?php

namespace App\Http\Controllers;

use App\Http\Requests\PrinterRequest;
use App\Services\PrinterService;

class PrinterController extends Controller{
    public function __construct(private PrinterService $printer_service){}

    public function print(PrinterRequest $request)
    {
        $validated = $request->validated();

        $pesan = $this->printer_service->print($validated['format'], $validated['file']);

        return response()->json([
            'success' => true,
            'code' => 200,
            'message' => $pesan
        ],200);
    }
}