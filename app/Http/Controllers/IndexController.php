<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class IndexController extends Controller
{
    //
    public function index(Request $request)
    {
        try {
            $request->session()->get("userData");
            $contentMain = (object) ['enable_otp' => 1];
            return view("index", compact("contentMain"));

        } catch (\Illuminate\Database\QueryException $e) {
            //throw $th;
        }
    }

    /**
     * Send OTP / Check Mobile logic
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'mobile' => 'required|digits:10',
        ]);

        $mobile = $request->mobile;
        $user = User::where('mobile', $mobile)->first();

        // If user does not exist and name wasn't provided yet
        if (!$user && !$request->filled('name')) {
            return response()->json([
                'success' => true,
                'exists' => false,
                'step' => 1,
                'message' => 'Mobile number not registered. Please enter your Full Name.'
            ]);
        }

        // Store OTP details in session (Default OTP is 1234)
        $otp = '1234';
        session([
            'otp_code' => $otp,
            'otp_mobile' => $mobile,
            'otp_name' => $request->name ?? null,
        ]);

        return response()->json([
            'success' => true,
            'exists' => (bool)$user,
            'step' => 2,
            'message' => 'OTP sent successfully. (Default OTP: 1234)'
        ]);
    }

    /**
     * Verify OTP and Login / Register Customer
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'mobile' => 'required|digits:10',
            'otp' => 'required',
        ]);

        $inputOtp = trim($request->otp);
        $sessionOtp = session('otp_code', '1234');

        // Check if OTP matches default 1234 or session OTP
        if ($inputOtp !== '1234' && $inputOtp !== $sessionOtp) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid OTP code. Please enter 1234.'
            ], 422);
        }

        $user = User::where('mobile', $request->mobile)->first();

        if ($user) {
            Auth::login($user, true);
            return response()->json([
                'success' => true,
                'message' => 'Logged in successfully!',
                'redirect_url' => route('website')
            ]);
        }

        // If user doesn't exist, register with name and role Customer
        $name = $request->filled('name') ? $request->name : session('otp_name', 'Customer');
        $emailPlaceholder = $request->mobile . '@bikriworld.local';

        $user = User::create([
            'name' => $name,
            'mobile' => $request->mobile,
            'email' => $emailPlaceholder,
            'password' => bcrypt(Str::random(16)),
        ]);

        // Assign role 'Customer'
        try {
            $role = Role::firstOrCreate(['name' => 'Customer']);
            $user->assignRole($role);
        } catch (\Exception $e) {
            // Role fallback
        }

        Auth::login($user, true);

        return response()->json([
            'success' => true,
            'message' => 'Registered & logged in successfully as Customer!',
            'redirect_url' => route('website')
        ]);
    }
}

