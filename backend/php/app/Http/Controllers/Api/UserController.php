<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Mail\UserRegisteredMail;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    // ✅ Register
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'mobile'   => 'required|string|unique:users',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = User::create([
            'name'     => $request->name,
            'mobile'   => $request->mobile,
            'password' => Hash::make($request->password),
        ]);



Mail::raw(
    "User {$user->name} has registered with us\n\nDetails are as follows:-\n\nUser Name: {$user->name}\nUser Mobile: {$user->mobile}\n\nThanks,",
    function ($message) {
        $message->to('info@opticosolutions.com')
                ->subject('Optico EmpMngt System: User Registration');
    }
);


        return response()->json([
            'message' => 'User registered successfully',
            'user'    => $user
        ], 201);
    }

    // ✅ Login
    public function login(Request $request)
    {
        $user = User::where('mobile', $request->mobile)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        return response()->json([
            'message' => 'Login successful',
            'user'    => $user
        ], 200);
    }
}
