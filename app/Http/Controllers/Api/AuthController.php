<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Register Customer
     */
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:customers,email',
            'phone'    => 'required|string|max:20|unique:customers,phone',
            'password' => 'required|min:6',
            'address'  => 'required',
        ]);

        $customer = Customer::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password),
            'address'  => $request->address,
        ]);

        $token = $customer->createToken('flutter')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Register berhasil',
            'token' => $token,
            'customer' => $customer,
        ]);
    }

    /**
     * Login Customer
     */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $customer = Customer::where('email', $request->email)->first();

        if (!$customer || !Hash::check($request->password, $customer->password)) {

    return response()->json([
        'status' => false,
        'message' => 'Email atau password salah',
    ], 401);

}

        $token = $customer->createToken('flutter')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Login berhasil',
            'token' => $token,
            'customer' => $customer,
        ]);
    }

    /**
     * Profile
     */
    public function me(Request $request)
    {
        return response()->json([
            'status' => true,
            'customer' => $request->user(),
        ]);
        
    }

    /**
 * Update Profile
 */
public function updateProfile(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:100',
        'phone' => 'required|string|max:20',
        'address' => 'required',
    ]);

    $customer = $request->user();

    $customer->update([
        'name' => $request->name,
        'phone' => $request->phone,
        'address' => $request->address,
    ]);

    return response()->json([
        'status' => true,
        'message' => 'Profil berhasil diperbarui',
        'customer' => $customer->fresh(),
    ]);
}

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Logout berhasil',
        ]);
    }
}