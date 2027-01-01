<?php

namespace App\Support;

use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Http\Request;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\Mime\Address;

/**
 * Keeps copies of emails while developing, when none are really sent. They
 * contain sign-in links, so this must never work on a public server.
 */
class DevMailbox
{
    private const KEEP = 50;

    public static function enabled(): bool
    {
        return app()->environment('local', 'testing');
    }

    /**
     * Only for a browser on this computer, not others on the same network.
     */
    public static function allows(Request $request): bool
    {
        return self::enabled() && in_array($request->ip(), ['127.0.0.1', '::1'], true);
    }

    public static function keep(MessageSent $event): void
    {
        if (! self::enabled()) {
            return;
        }

        $message = $event->message;
        $html = (string) $message->getHtmlBody();
        preg_match('/<a href="([^"]+)" class="button[^>]*>([^<]+)</', $html, $action);

        self::disk()->put(self::folder().'/'.Str::ulid().'.json', (string) json_encode([
            'to' => implode(', ', array_map(fn (Address $address): string => $address->getAddress(), $message->getTo())),
            'subject' => $message->getSubject(),
            'text' => $message->getTextBody(),
            'link' => isset($action[1]) ? html_entity_decode($action[1]) : null,
            'link_label' => isset($action[2]) ? html_entity_decode($action[2]) : null,
            'sent_at' => now()->toIso8601String(),
        ]));

        self::disk()->delete(array_slice(self::files(), self::KEEP));
    }

    /**
     * @return list<array{to: string, subject: string, text: string, link: string|null, link_label: string|null, sent_at: Carbon}>
     */
    public static function messages(): array
    {
        return array_map(function (string $file): array {
            $message = json_decode((string) self::disk()->get($file), true);

            return [...$message, 'sent_at' => Carbon::parse($message['sent_at'])];
        }, self::files());
    }

    /**
     * @return list<string> Newest first.
     */
    private static function files(): array
    {
        $files = self::disk()->files(self::folder());
        rsort($files);

        return $files;
    }

    private static function folder(): string
    {
        // Tests must not mix with the developer's own emails.
        return 'dev-mail/'.app()->environment();
    }

    private static function disk(): Filesystem
    {
        return Storage::disk('local');
    }
}
