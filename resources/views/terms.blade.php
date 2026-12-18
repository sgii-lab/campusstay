<x-layouts.page title="Terms and conditions" :note="'Version '.config('campusstay.legal.terms')">
    <p>These terms apply when you create an account on CampusStay ZW or use the site.</p>

    <h2>1. What CampusStay offers</h2>
    <p>CampusStay is still being built. Today you can create an account, manage it, and, as a landlord, invite staff. Property listings, applications, bookings and payments are not available yet. We will update these terms before they open.</p>

    <h2>2. Your account</h2>
    <ul>
        <li>Give accurate information when you register, including your date of birth.</li>
        <li>You must be 18 or over to register as a landlord.</li>
        <li>Keep your password to yourself. Tell us if you think someone else has used your account.</li>
        <li>Do not use CampusStay for fraud or anything illegal, or to harass others.</li>
    </ul>

    <h2>3. Organisations and staff</h2>
    <p>If you own an organisation on CampusStay, you decide who joins it and what they may do. Remove people who should no longer have access.</p>

    <h2>4. Suspension and closing your account</h2>
    <p>We may suspend an account that breaks these terms. You can delete your account at any time from your profile page. If you are the only owner of an organisation that has other staff, make someone else an owner first.</p>

    <h2>5. Privacy</h2>
    <p>The <a href="{{ route('privacy') }}" class="link">privacy policy</a> explains what we store and why.</p>

    <h2>6. Liability</h2>
    <p>CampusStay is a platform, not a landlord or an agent. As far as the law allows, we are not liable for agreements that people make with each other outside the site.</p>

    <h2>7. Changes</h2>
    <p>When these terms change, we publish them here with a new version.</p>

    <h2>8. Governing law</h2>
    <p>The laws of Zimbabwe apply to these terms.</p>

    <h2>9. Questions</h2>
    <p>Write to <a href="mailto:{{ config('campusstay.support.email') }}" class="link">{{ config('campusstay.support.email') }}</a>.</p>
</x-layouts.page>
