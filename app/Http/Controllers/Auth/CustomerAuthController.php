<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeEmail;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules;

class CustomerAuthController extends Controller
{
    protected function getSettings(): array
    {
        return Setting::all()->pluck('value', 'key')->toArray();
    }

    public function showLoginForm()
    {
        return view('auth.login', ['settings' => $this->getSettings()]);
    }

    /**
     * Handle authentication via Email OR Username
     */
    public function login(Request $request)
    {
        $loginInput = $request->input('login') ?? $request->input('email');

        $request->validate([
            'password' => ['required'],
        ]);

        if (!$loginInput) {
            return back()->withErrors(['login' => 'Email or Username is required.']);
        }

        // Filament login credential resolution matching logic
        $field = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $field    => $loginInput,
            'password' => $request->input('password'),
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('account.dashboard'));
        }

        return back()->withErrors([
            'login' => __('auth.failed'),
        ])->onlyInput('login');
    }

    public function showRegisterForm()
    {
        $settings = $this->getSettings();
        $isRegistrationEnabled = filter_var($settings['enable_customer_registration'] ?? true, FILTER_VALIDATE_BOOLEAN);

        if (!$isRegistrationEnabled) {
            return redirect()->route('login')->withErrors(['registration' => 'Customer registration is currently disabled.']);
        }

        return view('auth.register', ['settings' => $settings]);
    }

    public function register(Request $request)
    {
        $settings = $this->getSettings();
        $isRegistrationEnabled = filter_var($settings['enable_customer_registration'] ?? true, FILTER_VALIDATE_BOOLEAN);

        if (!$isRegistrationEnabled) {
            return redirect()->route('login')->withErrors(['registration' => 'Customer registration is currently disabled.']);
        }

        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'phone'    => ['nullable', 'string', 'max:20'],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'customer',
            'phone'    => $request->phone,
        ]);

        // Triggers Laravel's built-in email verification notification
        event(new Registered($user));

        Auth::login($user);

        // Dispatch Welcome Email Notification
        try {
            Mail::to($user->email)->send(
                new WelcomeEmail($user, $settings['site_name'] ?? 'Our Restaurant')
            );
        } catch (\Exception $e) {
            Log::error('Welcome Email Notification Failed: ' . $e->getMessage());
        }

        return redirect()->route('account.dashboard');
    }

    /**
     * Show Forgot Password View
     */
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password', ['settings' => $this->getSettings()]);
    }

    /**
     * Display the password reset view with the token.
     */
    public function showResetPasswordForm(Request $request, string $token = null)
    {
        return view('auth.reset-password', [
            'token'    => $token,
            'email'    => $request->email,
            'settings' => $this->getSettings(),
        ]);
    }

    /**
     * Process resetting the customer password.
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();

                Auth::login($user);
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('account.dashboard')->with('status', __($status));
        }

        return back()->withErrors(['email' => [__($status)]]);
    }

    /**
     * Send Password Reset Link Email
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink($request->only('email'));

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', __($status));
        }

        return back()->withErrors(['email' => __($status)]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}