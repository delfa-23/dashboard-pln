<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PekerjaanController extends Controller
{
    public function index(Request $request)
    {
        $pekerjaan = $request->user()->pekerjaan()->latest()->get();

        return response()->json([
            'success' => true,
            'data' => $pekerjaan
        ]);
    }
}
