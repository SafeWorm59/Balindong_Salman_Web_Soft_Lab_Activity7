<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\TwoFactorCode;
use App\Models\User;
use App\Notifications\TwoFactorCodeNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TwoFactorController extends Controller
{
    /**
     * Show the 2FA verification form.
     */
    public function showForm()
    {
        return view('auth.two-factor');
    }

    /**
     * Verify the 2FA code.
     */
public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6',
        ]);

        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $user = Auth::user();
        
        $twoFactorCode = TwoFactorCode::where('user_id', $user->id)
            ->where('code', $request->code)
            ->first();

        if (!$twoFactorCode) {
            return back()->withErrors(['code' => 'Invalid verification code.']);
        }

        if ($twoFactorCode->isExpired()) {
            $twoFactorCode->delete();
            return back()->withErrors(['code' => 'Verification code has expired.']);
        }

        // Delete the used code
        $twoFactorCode->delete();

        // Clear pending flag and mark verified
        $request->session()->forget('2fa_pending');
        $request->session()->put('2fa_verified', true);

        // Regenerate session
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))->with('status', 'Successfully verified!');
    }

    /**
     * Generate and send a new 2FA code.
     */
    public function resend(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $user = Auth::user();
        
        // Delete any existing codes
        TwoFactorCode::where('user_id', $user->id)->delete();

        // Generate new code
        $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        
        $twoFactorCode = TwoFactorCode::create([
            'user_id' => $user->id,
            'code' => $code,
            'expires_at' => now()->addMinutes(10),
        ]);

        // Send the code via email
        $user->notify(new TwoFactorCodeNotification($twoFactorCode));

        return back()->with('status', 'A new verification code has been sent to your email.');
    }

    /**
     * Enable 2FA for the user.
     */
    public function enable(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $user = $request->user();

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'The password is incorrect.']);
        }

        // Generate and send initial code
        $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        
        $twoFactorCode = TwoFactorCode::create([
            'user_id' => $user->id,
            'code' => $code,
            'expires_at' => now()->addMinutes(10),
        ]);

        $user->notify(new TwoFactorCodeNotification($twoFactorCode));

        // Store that we're in the process of enabling 2FA
        session(['2fa_enable_pending' => true]);

        return redirect()->route('2fa.verify.enable')->with('status', 'Enter the code sent to your email to enable 2FA.');
    }

    /**
     * Show form to verify 2FA enablement.
     */
    public function showVerifyEnableForm()
    {
        if (!session('2fa_enable_pending')) {
            return redirect()->route('dashboard');
        }

        return view('auth.verify-enable-2fa');
    }

    /**
     * Complete 2FA enablement.
     */
    public function completeEnable(Request $request)
    {
        if (!session('2fa_enable_pending')) {
            return redirect()->route('dashboard');
        }

        $request->validate([
            'code' => 'required|digits:6',
        ]);

        $user = $request->user();
        
        $twoFactorCode = TwoFactorCode::where('user_id', $user->id)
            ->where('code', $request->code)
            ->first();

        if (!$twoFactorCode) {
            return back()->withErrors(['code' => 'Invalid verification code.']);
        }

        if ($twoFactorCode->isExpired()) {
            $twoFactorCode->delete();
            return back()->withErrors(['code' => 'Verification code has expired.']);
        }

        // Update user to enable 2FA
        $user->two_factor_enabled = true;
        $user->save();

        // Delete the code
        $twoFactorCode->delete();

        // Clear session
        session(['2fa_enable_pending' => true, '2fa_verified' => true]);

        return redirect()->route('dashboard')->with('status', 'Two-factor authentication has been enabled!');
    }

    /**
     * Disable 2FA for the user.
     */
    public function disable(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $user = $request->user();

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['password' => 'The password is incorrect.']);
        }

        // Disable 2FA
        $user->two_factor_enabled = false;
        $user->save();

        // Delete any existing codes
        TwoFactorCode::where('user_id', $user->id)->delete();

        return back()->with('status', 'Two-factor authentication has been disabled.');
    }
}

