<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $user = User::where('username', $request->username)->first();

        if (! $user || ! Hash::check((string) $request->password, $user->password)) {
            return response()->json(['message' => 'Wrong username or password'], 401);
        }

        return response()->json([
            'message' => 'Login success',
            'data' => [
                'id' => $user->id,
                'username' => $user->username,
                'role' => $user->role,
                'token' => $user->createToken('token')->plainTextToken,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logout success']);
    }
}