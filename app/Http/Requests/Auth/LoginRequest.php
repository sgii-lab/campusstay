<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * The callback runs only after the password is accepted, so the special
     * cases reveal nothing to someone guessing.
     *
     * @throws ValidationException
     * @throws HttpResponseException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $accepted = null;

        $signedIn = Auth::attemptWhen(
            $this->only('email', 'password'),
            function (User $user) use (&$accepted): bool {
                $accepted = $user;

                return $user->isActive() && ! $user->isPlatformStaff();
            },
            $this->boolean('remember'),
        );

        if ($accepted === null) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages(['email' => trans('auth.failed')]);
        }

        RateLimiter::clear($this->throttleKey());

        if (! $accepted->isActive()) {
            throw ValidationException::withMessages(['email' => trans('auth.suspended')]);
        }

        // Platform staff sign in where the authenticator code is checked.
        if (! $signedIn) {
            throw new HttpResponseException(redirect()->route('filament.admin.auth.login'));
        }
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
