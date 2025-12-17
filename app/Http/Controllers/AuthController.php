<?php
namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
       public function index()
       {
          return view('index');
       }

       public function registerForm()
       {
          return view('auth.register');
       }

       public function register(Request $request)
       {
              $request->validate([
                'name'       => 'required|string|min:3|max:100',
                'email'      => 'required|email',
                'password'   => ['required','confirmed',Password::min(8)->mixedCase()->numbers()->symbols()],
              ]);

              DB::beginTransaction();
              try {

                      DB::table('users')->insert([
                            'name'     => $request->name,
                            'email'    => $request->email,
                            'password' => Hash::make($request->password)
                     ]);

                     DB::commit();
                     return redirect()->back()->with('success','Registration successful!');

              } catch (\Exception $e){
                     DB::rollBack();
                     return redirect()->back()->with('error', 'Something went wrong. Please try again later.')->withInput();
              }
       }

       public function loginForm()
       {
         return view('auth.login');
       }

       public function login(Request $request)
       {

            $request->validate([
                'email'    => 'required|email|exists:users,email',
                'password' => ['required',Password::min(8)->mixedCase()->numbers()->symbols()],
            ]);

            try {
                    $user = DB::table('users')->where('email', $request->email)->first();
                    if (!$user){
                        return back()->withErrors(['email' => "User does not exist!"])->withInput();
                    }
                    if (!Hash::check($request->password, $user->password)){
                        return back()->withErrors(['password' => "Invalid password!"])->withInput();
                    }
                    if(!Auth::attempt($request->only('email','password'))) {
                        return back()->withErrors(['email' => "Authentication failed!"])->withInput();
                    }
                    return redirect()->route('index')->with('success',"Login successful!");
            } catch (\Exception $e){
                    return back()->withErrors(['email' => "Something went wrong. Please try again later."])->withInput();
            }
       }

       public function forgotPassword()
       {
          return view('auth.forgot-password');
       }

       public function sendResetLink(Request $request)
       {
              $request->validate([
                 'email' => 'required|email|exists:users,email'
              ]);

              $token = Str::random(64);
              DB::table('password_reset_tokens')->where('email',$request->email)->delete();

       
              DB::table('password_reset_tokens')->insert([
                     'email'      => $request->email,
                     'token'      => $token,
                     'created_at' => Carbon::now()
              ]);

              $resetLink = url('/reset-password/'.$token.'?email='.$request->email);
              Mail::send('emails.reset-password', ['link' => $resetLink], function ($message) use ($request) {
                     $message->to($request->email);
                     $message->subject('Reset Your Password');
              });

              Session::put('email', $request->email);
              return back()->with('success','Password reset link sent to your registered email.');
       }
       
       public function resendResetLink(Request $request)
       {
              $request->validate([
                'email' => 'required|email|exists:users,email'
              ]);

              $email = Session::get('email');
              $lastRequest = DB::table('password_reset_tokens')->where('email', $email)->orderBy('created_at','desc')->first();

              if($lastRequest && Carbon::parse($lastRequest->created_at)->addMinutes(1)->isFuture()){
                            return back()->withErrors([
                              'email' => 'Please wait for 1 minutes to requesting another reset link.'
                            ]);
              }

              DB::table('password_reset_tokens')->where('email',$request->email)->delete();
              $token = Str::random(64);

              DB::table('password_reset_tokens')->insert([
                     'email'      => $request->email,
                     'token'      => $token,
                     'created_at' => Carbon::now()
              ]);

              $resetLink = url('/reset-password/' . $token . '?email=' . $request->email);
              Mail::send('emails.reset-password',[
                     'link' => $resetLink
              ], function ($message) use ($request){
                     $message->to($request->email);
                     $message->subject('Reset Your Password');
              });

             return back()->with('success', 'Password reset link has been resent successfully.');

       }

       public function resetPasswordForm()
       {
         return view('auth.reset-password');
       }

       public function resetPassword(Request $request)
       {
              $request->validate([
                     'email'    => 'required|email|exists:users,email',
                     'password' => 'required|min:8|confirmed'
              ]);
              $reset = DB::table('password_reset_tokens')->where('email', $request->email)->first();
              if (!$reset){
                     return back()->withErrors(['email' => 'Invalid or expired reset request.']);
              }
              if (Carbon::parse($reset->created_at)->addMinutes(60)->isPast()) {
                     DB::table('password_reset_tokens')->where('email', $request->email)->delete();
                     return back()->withErrors([ 'email' => 'Reset link has expired.']);
              }

              DB::table('users')
                ->where('email',$request->email)
                ->update([
                    'password'   => Hash::make($request->password),
                    'updated_at' => now()
                ]);
              DB::table('password_reset_tokens')->where('email',$request->email)->delete();
              Session::forget('email');
              return redirect()->back()->with('success','Password updated successfully. Please login.');
       }

       public function logout()
       {
              Auth::logout();
              request()->session()->invalidate();
              request()->session()->regenerateToken();
              return redirect()->route('login');
       }

}