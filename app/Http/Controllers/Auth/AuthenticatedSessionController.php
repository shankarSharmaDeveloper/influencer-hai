<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
require_once app_path('Helpers/UserActivity.php');
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Larinfo;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     *
     * @param  \App\Http\Requests\Auth\LoginRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(LoginRequest $request)
    {
        $request->validate([
            'g-recaptcha-response' => 'required'
        ]);
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => env('RECAPTCHA_SECRET_KEY'),
            'response' => $request->input('g-recaptcha-response'),
            'remoteip' => $request->ip(),
        ]);

        $result = $response->json();

        if (!$result['success']) {
            userActivityLog(1, 'Wrong Captcha was submited',null, null ,null , json_encode(['Email'=>$request->email,'Password'=>$request->password,'Trying to LoggIn at'=>now()->toDateTimeString()]));
            return back()->withErrors(['captcha' => 'Captcha verification failed']);
        }
        $request->authenticate();

        $request->session()->regenerate();

        if(Auth::user()->role === 'subadmin'){
            $ip = $request->input('local_ip');
            userActivityLog(Auth::id(), 'SubAdmin LoggedIn '.$ip,null, null ,null , json_encode(['SubAdmin ID'=>Auth::id(),'LoggedIn at'=>now()->toDateTimeString(),]));
        }

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Destroy an authenticated session.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('login');
    }
}
