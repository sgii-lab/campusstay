<x-layouts.page title="Contact us">
    <p>Write to us or call. Tell us which email address you registered with if your question is about your account, but never send your password.</p>
    <dl class="mt-6 space-y-5">
        <div>
            <dt class="font-semibold text-navy-900">Email</dt>
            <dd><a href="mailto:{{ config('campusstay.support.email') }}" class="link inline-flex min-h-11 items-center">{{ config('campusstay.support.email') }}</a></dd>
        </div>
        <div>
            <dt class="font-semibold text-navy-900">Phone</dt>
            <dd><a href="tel:{{ str_replace(' ', '', config('campusstay.support.phone')) }}" class="link inline-flex min-h-11 items-center">{{ config('campusstay.support.phone') }}</a></dd>
        </div>
    </dl>
</x-layouts.page>
