<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Operator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->only(['username', 'password']);

        $operator = Operator::where('username', $data['username'])
            ->where('status', 1)
            ->first();

        if (!$operator || !Hash::check($data['password'], $operator->password)) {
            return response()->json([
                'status' => 'error',
            ], 401);
        }

        $token = $operator->createToken('api-token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'token'  => $token,
        ]);
    }
}
