<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Auth\Events\PasswordReset;
use Auth;
use App\Models\User;
use App\Utility\NotificationUtility;
use Illuminate\Foundation\Auth\RegistersUsers;
use App\Utility\SmsUtility;
use Hash;
use Notification;
use App\Mail\EmailManager;
use App\Models\TempUser;
use App\Models\Cart;
use Mail;
class OTPVerificationController extends Controller
{

    use RegistersUsers;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function verification(Request $request){
        if (Auth::check() && Auth::user()->email_verified_at == null) {
            return view('otp_systems.frontend.user_verification');
        }
        if(request()->session()->get('temp_user_id')){
            return view('otp_systems.frontend.user_verification');
        }
        else {
            flash('You have already verified your account')->warning();
            return redirect()->route('home');
        }
    }


    /**
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    // public function verify_account(Request $request){
    //     $user = Auth::user();
    //     if ($user->verification_code == $request['verification_code']) {
    //         $user->email_verified_at = date('Y-m-d h:m:s');
    //         if($request['verify_type'] != null){
    //             if($request['new_email'] != null){
    //                 $user->email = $request['new_email'];
    //                 flash('Your email has been changed successfully')->success();
    //             }
    //             else if($request['new_phone'] != null){
    //                 $user->phone = $request['new_phone'];
    //                 flash('Your phone number has been changed successfully')->success();
    //             }
    //             $user->save();
    //             return redirect()->route('profile');
    //         }
    //         else{
    //             $user->save();
    //             if($user->email != null){
    //                 $array['view'] = 'emails.otp_verification';
    //                 $array['user'] = $user;
    //                 $array['subject'] = translate('Registeration of APPTAK Account!');
    //                 $array['title'] = translate('Hi').' '.$user->name;
    //                 $array['description'] = ''.translate("Congratulation, Welcome to AppTak! Your account has been registered successfully.");
    //                 $array['from'] = env('MAIL_FROM_ADDRESS');
    //                 try {
    //                     Mail::to($user->email)->send(new EmailManager($array));
    //                 } 
    //                 catch (\Exception $e) {
    //                     \Log::info($e->getMessage());
    //                 }
    //             }
    //             flash('Your account has been verified successfully')->success();
    //             return redirect()->route('home');
    //         }
    //     }
    //     else{
    //         flash('Incorrect OTP Code')->error();
    //         return back();
    //     }
    // }
    
    public function verify_account(Request $request){
        if($request['verify_type'] != null){
            $user = Auth::user();
            if ($user->verification_code == $request['verification_code']) {
                $user->email_verified_at = date('Y-m-d h:m:s');
                if($request['new_email'] != null){
                    $user->email = $request['new_email'];
                    flash('Your email has been changed successfully')->success();
                }
                else if($request['new_phone'] != null){
                    $user->phone = $request['new_phone'];
                    flash('Your phone number has been changed successfully')->success();
                }
                $user->save();
                return redirect()->route('profile');
            }
            else{
                flash('Incorrect OTP Code')->error();
                return back();
            }
        }
        else{
            if(request()->session()->get('temp_user_id')){
                $temp_user_id = session()->get('temp_user_id');
                $tempuser = TempUser::where('temp_user_id',$temp_user_id)->first();
                if($tempuser != null){
                    if($tempuser->verification_code == $request['verification_code']){
                        $user = User::create([                            
                            'name' => $tempuser->name,
                            'phone' => $tempuser->phone,
                            'email' => $tempuser->email,
                            'password' => $tempuser->password,
                            'verification_code' => $request['verification_code'],
                        ]);

                        $tempuser->delete();

                        Cart::where('temp_user_id', $temp_user_id)
                            ->update([
                                'user_id' => $user->id,
                                'temp_user_id' => null
                            ]
                        );
                        session()->forget('temp_user_id');                                
                        
                        $this->guard()->login($user);

                        if($user->email != null){
                            $array['view'] = 'emails.otp_verification';
                            $array['user'] = $user;
                            $array['subject'] = translate('Registeration of APPTAK Account!');
                            $array['title'] = translate('Hi').' '.$user->name;
                            $array['description'] = ''.translate("Congratulation, Welcome to AppTak! Your account has been registered successfully.");
                            $array['from'] = env('MAIL_FROM_ADDRESS');
                            try {
                                Mail::to($user->email)->send(new EmailManager($array));
                            } 
                            catch (\Exception $e) {
                                \Log::info($e->getMessage());
                            }
                        }

                        flash('Your account has been verified successfully')->success();
                        return redirect()->route('home');
                    }
                    else{
                        flash('Incorrect OTP Code')->error();
                        return back();
                    }
                }
                else{
                    flash('No User Found')->error();
                    return back();
                }
            }
        }
        
    }

    public function verify_phone(Request $request){
        $user = Auth::user();
        if ($user->verification_code == $request->verification_code) {
            $user->email_verified_at = date('Y-m-d h:m:s');
            $user->save();

            flash('Your phone number has been verified successfully')->success();
            return redirect()->route('home');
        }
        else{
            flash('Invalid Code')->error();
            return back();
        }
    }

    /**
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function resend_verification_code(Request $request){
        $user = Auth::user();
        if($user == null){
            if(request()->session()->get('temp_user_id')){
                $tempId = request()->session()->get('temp_user_id');
                $user = TempUser::where('temp_user_id', $tempId)->first();
            }
        }
        $user->verification_code = rand(100000,999999);
        $user->save();
        if($request->verify_type != null){
            if($request->new_email != null){
                NotificationUtility::update_email_verification($user,$request->new_email);
            }
            else if($request->new_phone != null){
                SmsUtility::update_phone($user,$request->new_phone);
            }
            else{                
                NotificationUtility::email_verification($user);
            }
        }
        else{
            if($request->new_email == null && $request->new_phone == null && $user->email != null){
                NotificationUtility::email_verification($user);
            }
            else if($request->new_email == null && $request->new_phone == null && $user->email == null){
                SmsUtility::password_reset($user);
            }
        }
        
        if($request->verify_type != null){
            if($request->new_phone != null){
                flash(translate('A verification code has been sent to the new Phone number you provided us with.'))->success();
            }
            else{
                flash(translate('A verification code has been sent to the new email you provided us with.'))->success();
            }
            return view('otp_systems.frontend.user_verification')->with(['verify_type'=>$request->verify_type,'new_email'=>$request->new_email]);
        }
        else{
            flash(translate('A verification code has been sent to the email you provided us with.'))->success();
            return view('otp_systems.frontend.user_verification');
        }
    }

    /**
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    public function reset_password_with_code(Request $request)
    {
        $phone = "+{$request['country_code']}{$request['phone']}";
        if (($user = User::where('email', $request->email)->where('verification_code', $request->code)->first()) != null) {
            if ($request->password == $request->password_confirmation) {
                $user->password = Hash::make($request->password);
                $user->email_verified_at = date('Y-m-d h:m:s');
                $user->save();
                event(new PasswordReset($user));
                auth()->login($user, true);

                if (auth()->user()->user_type == 'admin' || auth()->user()->user_type == 'staff') {
                    flash("Password has been reset successfully")->success();
                    return redirect()->route('admin.dashboard');
                }
                flash("Password has been reset successfully")->success();
                return redirect()->route('home');
            } else {
                flash("Password and confirm password didn't match")->warning();
                return view('otp_systems.frontend.auth.passwords.reset_with_phone')->with(['type'=>$request->type]);
            }
        }
        else if (($user = User::where('phone', $phone)->where('verification_code', $request->code)->first()) != null) {
            if ($request->password == $request->password_confirmation) {
                $user->password = Hash::make($request->password);
                $user->email_verified_at = date('Y-m-d h:m:s');
                $user->save();
                event(new PasswordReset($user));
                auth()->login($user, true);

                if (auth()->user()->user_type == 'admin' || auth()->user()->user_type == 'staff') {
                    flash("Password has been reset successfully")->success();
                    return redirect()->route('admin.dashboard');
                }
                flash("Password has been reset successfully")->success();
                return redirect()->route('home');
            } else {
                flash("Password and confirm password didn't match")->warning();
                return view('otp_systems.frontend.auth.passwords.reset_with_phone')->with(['type'=>$request->type]);;
            }
        } 
        else {
            flash("Verification code mismatch")->error();
            return view('otp_systems.frontend.auth.passwords.reset_with_phone')->with(['type'=>$request->type]);;
        }
    }

    /**
     * @param  User $user
     * @return void
     */

    public function send_code($user){
        if($user->email != null){
            NotificationUtility::email_verification($user);
        }
        else{
            SmsUtility::phone_number_verification($user);
        }
    }

    /**
     * @param  Order $order
     * @return void
     */
    public function send_order_code($order){
        $phone = json_decode($order->shipping_address)->phone;
        if($phone != null){
            SmsUtility::order_placement($phone, $order);
        }
    }

    /**
     * @param  Order $order
     * @return void
     */
    public function send_delivery_status($order){
        $phone = json_decode($order->shipping_address)->phone;
        if($phone != null){
            SmsUtility::delivery_status_change($phone, $order);
        }
    }

    /**
     * @param  Order $order
     * @return void
     */
    public function send_payment_status($order){
        $phone = json_decode($order->shipping_address)->phone;
        if($phone != null){
            SmsUtility::payment_status_change($phone, $order);
        }
    }
}
