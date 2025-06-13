<?php

namespace App\Http\Controllers\Api\V2;

use App\Notifications\AppEmailVerificationNotification;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PasswordReset;
use App\Notifications\PasswordResetRequest;
use Illuminate\Support\Str;
use App\Http\Controllers\OTPVerificationController;

use Hash;

class PasswordResetController extends Controller
{
    public function forgetRequest(Request $request)
    {
        if ($request->send_code_by == 'email') {
            $user = User::where('email', $request->email_or_phone)->first();
        } else {
            $user = User::where('phone', $request->email_or_phone)->first();
        }


        if (!$user) {
            return response()->json([
                'RESULT' => 'Failure',
                'STATUS_CODE' => '0',
                'STATUS_MESSAGE' => translate('User not found'),
            ], 404);
        }

        if ($user) {
            $user->update(['verification_code' => rand(100000, 999999)]);
            $otpController = new OTPVerificationController();
            $otpController->send_code($user);
            
            // if ($request->send_code_by == 'phone') {} 
            // else {
            //     $user->notify(new AppEmailVerificationNotification());
            // }
            
            return response()->json([
                'RESULT' => 'Succeed',
                'STATUS_CODE' => '1',
                'STATUS_MESSAGE' => translate('code sent'),
            ], 200);
        }

    }

    public function confirmReset(Request $request)
    {
        $user = User::where('verification_code', $request->verification_code)->first();

        if ($user != null) {
            $user->update([
                'verification_code' => null,
                'password' => Hash::make($request->password),
            ]);
            return response()->json([
                'RESULT' => 'Succeed',
                'STATUS_CODE' => '1',
                'STATUS_MESSAGE' => translate('Your password is reset. Please login'),                
            ], 200);
        }
        else {
            return response()->json([
                'RESULT' => 'Succeed',
                'STATUS_CODE' => '1',
                'STATUS_MESSAGE' => translate('User not found'),
            ], 200);
        }
    }

    public function resendCode(Request $request)
    {

        if ($request->verify_by == 'email') {
            $user = User::where('email', $request->email_or_phone)->first();
        } else {
            $user = User::where('phone', $request->email_or_phone)->first();
        }


        if (!$user) {
         
                return response()->json([
                    'RESULT' => 'Succeed',
                    'STATUS_CODE' => '1',
                    'STATUS_MESSAGE' => "User is not found",                
                ], 200);
        }

        $user->verification_code = rand(100000, 999999);
        $user->save();

        if ($request->verify_by == 'email') {
            $user->notify(new AppEmailVerificationNotification());
        } else {
            $otpController = new OTPVerificationController();
            $otpController->send_code($user);
        }

        return response()->json([
            'RESULT' => 'Succeed',
            'STATUS_CODE' => '1',
            'STATUS_MESSAGE' => "A code is sent again",                
        ], 200);

   
    }
}
