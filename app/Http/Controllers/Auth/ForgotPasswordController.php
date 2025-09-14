<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset via phone
    | and includes functionality to send OTP to user's phone number.
    |
    */

    /**
     * Display the form to request a password reset link.
     *
     * @return \Illuminate\View\View
     */
    public function showLinkRequestForm()
    {
        return view('auth.passwords.phone');
    }

    /**
     * Send a reset link to the given user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function sendResetLinkEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = User::where('phone', $request->phone)->first();

        if (!$user) {
            return back()->withErrors(['phone' => 'We can\'t find a user with that phone number.'])->withInput();
        }

        // Generate OTP
        $token = rand(100000, 999999);

        // Store in password_resets table
        DB::table('password_resets')->updateOrInsert(
            ['email_or_phone' => $request->phone],
            [
                'token' => $token,
                'created_at' => now(),
            ]
        );

        // Here you would typically send SMS with OTP
        // For now, we'll just redirect to verification form
        return redirect()->route('password.verify')->with('phone', $request->phone);
    }
}
