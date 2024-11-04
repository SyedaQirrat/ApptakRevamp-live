<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use App\Models\User;
use App\Mail\EmailManager;
use App\Utility\SmsUtility;
use Mail;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Send a reset link to the given user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
     */
    public function sendResetLinkEmail(Request $request)
    {
        if (filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
            $user = User::where('email', $request->email)->first();
            if ($user != null) {
                $user->verification_code = rand(100000,999999);
                $user->save();

                $array['view'] = 'emails.otp_verification';
                $array['user'] = $user;
                $array['subject'] = translate('Verification of Email for your APPTAK Account!');
                $array['title'] = translate('Hi').' '.$user->name;
                $array['description'] = ''.translate("The verification code for your account verification is: ").$user->verification_code.'. '.translate("Verify your account with the following code, and then you can update your password.").'';
                $array['from'] = env('MAIL_FROM_ADDRESS');
                
                try {
                    Mail::to($user->email)->send(new EmailManager($array));
                } 
                catch (\Exception $e) {
                    \Log::info($e->getMessage());
                }

                return view('otp_systems.frontend.auth.passwords.reset_with_phone')->with(['type'=>'email','email'=>$request->email]);
                // return view('auth.passwords.reset');
            }
            else {
                flash(translate('No account exists with this email'))->error();
                return back();
            }
        }
        else{
            $phone = "+{$request['country_code']}{$request['phone']}";
            $user = User::where('phone', $phone)->first();
            if ($user != null) {
                $user->verification_code = rand(100000,999999);
                $user->save();
                SmsUtility::password_reset($user);
                // return view('otp_systems.frontend.auth.passwords.reset_with_phone')->with(['type'=>'phone','phone'=>$request['phone'],'country_code'=>$request['country_code']]);
            }
            else {
                flash(translate('No account exists with this phone number'))->error();
                return back();
            }
        }
    }

}
