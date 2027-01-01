<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use App\Modules\Identity\Enums\AccountType;
use App\Modules\Identity\Models\Invitation;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->mergeIfMissing(['role' => AccountType::Student->value]);
    }

    /**
     * People registering with the address they were invited on join as staff,
     * whatever the form says.
     */
    public function accountType(): AccountType
    {
        $invitation = Invitation::findUsable($this->session()->get('invitation_token'));

        return $invitation !== null && $invitation->email === $this->input('email')
            ? AccountType::Staff
            : AccountType::from($this->validated('role'));
    }

    /**
     * Under-18s may register as students and browse. Landlords must be adults.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $today = Carbon::today(config('campusstay.timezone'))->toDateString();

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', 'in:student,landlord'],
            'date_of_birth' => [
                'bail', 'required', 'date_format:Y-m-d', 'after:1900-01-01', "before:{$today}",
                Rule::when(
                    $this->input('role') === 'landlord',
                    'before_or_equal:'.User::latestAdultBirthDate(),
                ),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'whatsapp' => ['nullable', 'string', 'max:20'],
            'terms' => ['accepted'],
            'privacy' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'date_of_birth.before' => 'Enter a date of birth in the past.',
            'date_of_birth.before_or_equal' => 'You must be 18 or over to register as a landlord.',
            'terms.accepted' => 'Please accept the terms and conditions.',
            'privacy.accepted' => 'Please accept the privacy policy.',
        ];
    }
}
