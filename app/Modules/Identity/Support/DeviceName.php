<?php

namespace App\Modules\Identity\Support;

class DeviceName
{
    /**
     * A readable name such as "Chrome on Android". The browser reports this
     * itself, so it helps people recognise a device but proves nothing.
     */
    public static function from(?string $userAgent): string
    {
        $browser = self::match($userAgent, [
            'Edg' => 'Edge', 'OPR|Opera' => 'Opera', 'SamsungBrowser' => 'Samsung Internet',
            'Firefox|FxiOS' => 'Firefox', 'Chrome|CriOS' => 'Chrome', 'Safari' => 'Safari',
        ]);

        $system = self::match($userAgent, [
            'Android' => 'Android', 'iPhone' => 'iPhone', 'iPad' => 'iPad',
            'Windows' => 'Windows', 'Macintosh' => 'Mac', 'Linux|X11' => 'Linux',
        ]);

        return match (true) {
            $browser !== null && $system !== null => "{$browser} on {$system}",
            default => $browser ?? $system ?? 'Unknown device',
        };
    }

    /**
     * @param  array<string, string>  $names
     */
    private static function match(?string $userAgent, array $names): ?string
    {
        foreach ($names as $pattern => $name) {
            if (preg_match("/{$pattern}/", (string) $userAgent)) {
                return $name;
            }
        }

        return null;
    }
}
