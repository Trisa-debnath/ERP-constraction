<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\Auth\ChangePasswordRequest;
use App\Http\Requests\Backend\Auth\ForgotPasswordLinkRequest;
use App\Http\Requests\Backend\Auth\LoginRequest;
use App\Http\Requests\Backend\Auth\ProfileUpdateRequest;
use App\Http\Requests\Backend\Auth\ResetPasswordRequest;
use App\Modules\Company\Services\AuthenticationService;
use App\Repositories\UserDeviceRepository;
use App\Repositories\UserRepository;
use App\Services\FCMService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function __construct(private readonly AuthenticationService $authenticationService) {}

    /**
     * Admin login form
     */
    public function login()
    {
        return view('admin.auth.login');
    }

    /**
     * Handle admin login submission
     */
    public function authenticate(LoginRequest $request)
    {
        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        $remember = $request->filled('remember');

        $user = $this->authenticationService->attemptLogin($request, $credentials, $remember);

        if ($request->filled('fcm_token') && $request->filled('device_type')) {
            UserDeviceRepository::updateOrCreateDevice($user, $request);
        }

        activity()
            ->causedBy($user)
            ->performedOn($user)
            ->event('login')
            ->withProperties(['ip' => $request->ip()])
            ->log('User logged in');

        return redirect()->intended(route('admin.dashboard.index'))
            ->withSuccess(__('Logged in successfully!'));
    }

    /**
     * Handle logout for admin
     */
    public function logout(Request $request)
    {
        $locale = session('locale');

        $user = Auth::guard('web')->user();
        if ($user && $request->filled('fcm_token')) {
            UserDeviceRepository::deactivateDevice($user->id, $request->fcm_token);
        }

        if ($user) {
            activity()
                ->causedBy($user)
                ->performedOn($user)
                ->event('logout')
                ->withProperties(['ip' => $request->ip()])
                ->log('User logged out');
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($locale) {
            session(['locale' => $locale]);
        }

        return to_route('admin.auth.login')->withSuccess(__('Logged out successfully!'));
    }

    /**
     * Show the forgot password form
     */
    public function forgetPassword()
    {
        return view('admin.auth.forgot-password');
    }

    /**
     * Handle sending the password reset link to the user's email
     */
    public function sendResetLink(ForgotPasswordLinkRequest $request)
    {
        $status = $this->authenticationService->sendPasswordResetLink($request->string('email')->toString());

        return $status === Password::RESET_LINK_SENT
            ? back()->withSuccess(__($status))
            : back()->withErrors(['email' => __($status)]);
    }

    /**
     * Show the password reset form when user clicks the link in email
     */
    public function showResetForm(Request $request, string $token)
    {
        return view('admin.auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    /**
     * Handle the password reset form submission and update the user's password
     */
    public function resetPassword(ResetPasswordRequest $request)
    {
        $status = $this->authenticationService->resetPassword(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? to_route('admin.auth.login')->withSuccess(__($status))
            : back()->withErrors(['email' => [__($status)]]);
    }

    /**
     * Show the authenticated user's profile edit page.
     */
    public function editProfile()
    {
        $user = Auth::guard('web')->user();

        return view('admin.auth.profile', compact('user'));
    }

    /**
     * Update the authenticated user's profile.
     */
    public function updateProfile(ProfileUpdateRequest $request)
    {
        $user = Auth::guard('web')->user();

        UserRepository::updateByRequest($request, $user->id);

        return back()->withSuccess(__('Profile updated successfully.'));
    }

    /**
     * Show the authenticated user's change password page.
     */
    public function editPassword()
    {
        return view('admin.auth.change-password');
    }

    /**
     * Update the authenticated user's password.
     */
    public function updatePassword(ChangePasswordRequest $request)
    {
        $user = Auth::guard('web')->user();

        if (! Hash::check($request->current_password, $user->password)) {
            return back()
                ->withErrors(['current_password' => __('Current password is incorrect.')])
                ->withInput();
        }

        UserRepository::passwordResetByRequest($request, $user->id);

        return back()->withSuccess(__('Password changed successfully.'));
    }

    /**
     * Get Firebase web configuration for FCM
     * Returns minimal config - we'll handle token registration server-side
     */
    public function getFirebaseWebConfig(Request $request)
    {
        try {

            // Use FCMService to get the complete web configuration
            $webConfig = FCMService::getWebConfigForTenant();

            if (! $webConfig) {
                return $this->errorResponse('Firebase configuration not available. Please upload Firebase config in Central Admin.', 404);
            }

            return response()->json([
                'success' => true,
                'config' => $webConfig,
            ]);
        } catch (\Exception $e) {
            return $this->errorResponse('Failed to load Firebase configuration', 500);
        }
    }
}
