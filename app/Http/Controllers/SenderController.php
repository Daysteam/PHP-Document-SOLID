<?php

namespace App\Http\Controllers;

use App\Http\Requests\FileRequest;
use App\Services\SenderService;

class SenderController extends Controller
{
    public function __construct(private SenderService $sender_service){}

    public function send(FileRequest $request){
        $validated = $request->validated();

        $pesan = $this->sender_service->send($validated['sender'],$validated['file']);

        return response()->json([
            'success' => true,
            'code' => 200,
            'message' => $pesan
        ],200);
    }
}
