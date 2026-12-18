<x-layouts.public title="Test mailbox">
    <div class="mx-auto max-w-3xl space-y-6 px-4 py-10 sm:px-6">
        <div>
            <h1 class="text-3xl font-bold text-navy-800">Test mailbox</h1>
            <p class="mt-2 text-slate-600">Emails the site has written while you develop, newest first. Only this computer can open this page.</p>
        </div>

        @forelse ($messages as $message)
            <x-card :title="$message['subject']">
                <p class="[overflow-wrap:anywhere]">To {{ $message['to'] }}</p>
                <p class="text-sm text-slate-600">{{ $message['sent_at']->diffForHumans() }}</p>
                @if ($message['link'])
                    <x-button :href="$message['link']" class="mt-4">{{ $message['link_label'] }}</x-button>
                @endif
                <details class="mt-4">
                    <summary class="link inline-flex min-h-11 cursor-pointer items-center">Read the email</summary>
                    <p class="mt-2 whitespace-pre-line [overflow-wrap:anywhere]">{{ $message['text'] }}</p>
                </details>
            </x-card>
        @empty
            <x-empty-state title="No emails yet">
                <p>Register, reset a password or invite someone, then reload this page.</p>
            </x-empty-state>
        @endforelse
    </div>
</x-layouts.public>
