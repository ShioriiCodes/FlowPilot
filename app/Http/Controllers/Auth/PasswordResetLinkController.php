<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportException;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        try {
            $status = Password::sendResetLink(
                $request->only('email')
            );

            return $status == Password::RESET_LINK_SENT
                ? back()->with('status', __($status))
                : back()->withInput($request->only('email'))
                    ->withErrors(['email' => __($status)]);
        } catch (TransportException $e) {
            Log::error('Password reset mail failed: ' . $e->getMessage(), [
                'email' => $request->input('email'),
                'exception' => $e,
            ]);

            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'We couldn\'t send the reset link right now. Please try again in a few minutes or contact support.']);
        } catch (\Throwable $e) {
            Log::error('Password reset unexpected error: ' . $e->getMessage(), [
                'email' => $request->input('email'),
                'exception_class' => get_class($e),
                'exception' => $e,
            ]);

            $message = 'Something went wrong. Please try again later or contact support.';
            if (config('app.debug')) {
                $message = 'Debug: ' . get_class($e) . ' — ' . $e->getMessage();
            }

            return back()->withInput($request->only('email'))
                ->withErrors(['email' => $message]);
        }
    }
}
