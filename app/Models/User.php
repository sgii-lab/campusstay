<?php

namespace App\Models;

use App\Modules\Identity\Enums\AccountStatus;
use App\Modules\Identity\Models\Consent;
use Database\Factories\UserFactory;
use Filament\Auth\MultiFactor\App\Concerns\InteractsWithAppAuthentication;
use Filament\Auth\MultiFactor\App\Concerns\InteractsWithAppAuthenticationRecovery;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property AccountStatus $status
 * @property Carbon|null $date_of_birth
 * @property Carbon|null $suspended_at
 */
class User extends Authenticatable implements FilamentUser, HasAppAuthentication, HasAppAuthenticationRecovery, MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasUlids, InteractsWithAppAuthentication, InteractsWithAppAuthenticationRecovery, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'date_of_birth',
        'school',
        'school_id',
        'preferences',
        'phone',
        'whatsapp',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
            'status' => AccountStatus::class,
            'suspended_at' => 'datetime',
        ];
    }

    protected $attributes = [
        'status' => 'active',
    ];

    /**
     * The numeric ID stays the primary key; this one is safe to show publicly.
     *
     * @return list<string>
     */
    public function uniqueIds(): array
    {
        return ['public_id'];
    }

    /**
     * @return Attribute<string, string>
     */
    protected function email(): Attribute
    {
        return Attribute::make(set: fn (string $value): string => Str::lower($value));
    }

    /**
     * @return HasMany<Consent, $this>
     */
    public function consents(): HasMany
    {
        return $this->hasMany(Consent::class);
    }

    public function isActive(): bool
    {
        return $this->status === AccountStatus::Active;
    }

    /**
     * False when the date of birth is unknown.
     */
    public function isAdult(): bool
    {
        return $this->date_of_birth !== null
            && $this->date_of_birth->toDateString() <= self::latestAdultBirthDate();
    }

    /**
     * Someone born on this date turns 18 today in Zimbabwe.
     */
    public static function latestAdultBirthDate(): string
    {
        return Carbon::today(config('campusstay.timezone'))
            ->subYearsNoOverflow((int) config('campusstay.adult_age'))
            ->toDateString();
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->isAdmin() && $this->isActive();
    }

    /**
     * The name of the route for this user's dashboard.
     */
    public function dashboardRoute(): string
    {
        return match ($this->role) {
            'admin' => 'filament.admin.pages.dashboard',
            'landlord' => 'landlord.dashboard',
            default => 'student.dashboard',
        };
    }
}
