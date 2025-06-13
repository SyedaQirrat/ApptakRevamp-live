<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\Customer;
use App\Models\Cart;
use App\Models\BusinessSetting;
use App\OtpConfiguration;
use App\Http\Controllers\Controller;
use App\Http\Controllers\OTPVerificationController;
use App\Models\TempUser;
use App\Notifications\EmailVerificationNotification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;
use Cookie;
use Session;
use Nexmo;
use Twilio\Rest\Client;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/';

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
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => 'required|string|max:255',
            'password' => 'required|string|min:6|confirmed',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    // protected function create(array $data){

    //     if (filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    //         $user = User::create([
    //             'name' => $data['name'],
    //             'email' => $data['email'],
    //             'password' => Hash::make($data['password']),
    //             'verification_code' => rand(100000, 999999)
    //         ]);
    //     }
    //     else {
    //         if (addon_is_activated('otp_system')){
    //             $user = User::create([
    //                 'name' => $data['name'],
    //                 'phone' => '+'.$data['country_code'].$data['phone'],
    //                 'password' => Hash::make($data['password']),
    //                 'verification_code' => rand(100000, 999999)
    //             ]);

    //         }
    //     }
        
    //     $otpController = new OTPVerificationController();
    //     $otpController->send_code($user);
        
    //     if(session('temp_user_id') != null){
    //         Cart::where('temp_user_id', session('temp_user_id'))
    //                 ->update([
    //                     'user_id' => $user->id,
    //                     'temp_user_id' => null
    //         ]);

    //         Session::forget('temp_user_id');
    //     }

    //     if(Cookie::has('referral_code')){
    //         $referral_code = Cookie::get('referral_code');
    //         $referred_by_user = User::where('referral_code', $referral_code)->first();
    //         if($referred_by_user != null){
    //             $user->referred_by = $referred_by_user->id;
    //             $user->save();
    //         }
    //     }

    //     return $user;
    // }
    
    protected function create(array $data){
        if(request()->session()->get('temp_user_id')){
            $temp_user_id = request()->session()->get('temp_user_id');
        }
        else{
            $temp_user_id = bin2hex(random_bytes(10));
            request()->session()->put('temp_user_id', $temp_user_id);
        }
        if (filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $user = TempUser::where('email', $data['email'])->first();
            if($user != null){
                $user->update(
                    [
                        'temp_user_id' => $temp_user_id,
                        'name' => $data['name'],
                        'email' => $data['email'],
                        'password' => Hash::make($data['password']),
                        'verification_code' => rand(100000, 999999)
                    ]
                );
            }
            else{
                $user = TempUser::create([
                        'temp_user_id' => $temp_user_id,
                        'name' => $data['name'],
                        'email' => $data['email'],
                        'password' => Hash::make($data['password']),
                        'verification_code' => rand(100000, 999999)
                    ]
                );
            }
        }
        else {
            if (addon_is_activated('otp_system')){
                $user = TempUser::where('phone', '+'.$data['country_code'].$data['phone'])->first();
                if($user!= null){
                    $user->update(
                        [
                            'temp_user_id' => $temp_user_id,
                            'name' => $data['name'],
                            'phone' => '+'.$data['country_code'].$data['phone'],
                            'password' => Hash::make($data['password']),
                            'verification_code' => rand(100000, 999999)
                        ]
                    );
                }
                else{
                    $user = TempUser::create([
                        'temp_user_id' => $temp_user_id,
                        'name' => $data['name'],
                        'phone' => '+'.$data['country_code'].$data['phone'],
                        'password' => Hash::make($data['password']),
                        'verification_code' => rand(100000, 999999)
                    ]);
                }
            }
        }
        
        $otpController = new OTPVerificationController();
        $otpController->send_code($user);
        
        // if(session('temp_user_id') != null){
        //     Cart::where('temp_user_id', session('temp_user_id'))
        //             ->update([
        //                 'user_id' => $user->id,
        //                 'temp_user_id' => null
        //     ]);

        //     Session::forget('temp_user_id');
        // }

        // if(Cookie::has('referral_code')){
        //     $referral_code = Cookie::get('referral_code');
        //     $referred_by_user = User::where('referral_code', $referral_code)->first();
        //     if($referred_by_user != null){
        //         $user->referred_by = $referred_by_user->id;
        //         $user->save();
        //     }
        // }

        return $user;
    }

    public function register(Request $request)
    {
        if (filter_var($request->email, FILTER_VALIDATE_EMAIL)) {
            if(User::where('email', $request->email)->first() != null){
                flash(translate('Email or Phone already exists.'));
                return back();
            }
        }
        else{
            $phone = str_replace(" ", "", '+'.$request->country_code.$request->phone);
            if (User::where('phone', $phone)->first() != null) {
                flash(translate('Phone already exists.'));
                return back();
            }
        }

        $this->validator($request->all())->validate();

        $user = $this->create($request->all());

        // $this->guard()->login($user);

        if($user->email != null){
            if(BusinessSetting::where('type', 'email_verification')->first()->value != 1){
                $user->email_verified_at = date('Y-m-d H:m:s');
                $user->save();
                flash(translate('Registration successful.'))->success();
            }
            else {
                try {
                    flash(translate('Registration successful. Please verify your email.'))->success();
                } catch (\Throwable $th) {
                    $user->delete();
                    flash(translate('Registration failed. Please try again later.'))->error();
                }
            }
        }

        return $this->registered($request, $user) ?: redirect($this->redirectPath());
    }

    protected function registered(Request $request, $user)
    {
        if ($user->email == null || $user->email_verified_at == null) {
            return redirect()->route('verification');
        }
        elseif(session('link') != null){
            return redirect(session('link'));
        }
        else {
            return redirect()->route('home');
        }
    }
}
