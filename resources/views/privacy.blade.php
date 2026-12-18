<x-layouts.page title="Privacy policy" :note="'Version '.config('campusstay.legal.privacy')">
    <p>This policy explains what CampusStay ZW stores about you, why, and what you can do about it.</p>

    <h2>1. What we store</h2>
    <ul>
        <li><strong>Your details:</strong> name, email address, date of birth, and phone and WhatsApp numbers if you give them.</li>
        <li><strong>Your password:</strong> in a scrambled form that we cannot read.</li>
        <li><strong>Your agreement:</strong> which version of these pages you accepted, and when.</li>
        <li><strong>Signed-in devices:</strong> IP address, browser and last activity, for each device you are signed in on.</li>
        <li><strong>Your roles:</strong> the organisations or institutions you belong to, and what you may do there.</li>
        <li><strong>Invitations:</strong> the email address of anyone invited to join as staff.</li>
        <li><strong>A security log:</strong> sensitive actions such as password changes, invitations and suspensions, with the time, the account number and the IP address.</li>
    </ul>

    <h2>2. Why we store it</h2>
    <ul>
        <li>To run your account and send the emails it needs, such as confirming your address or resetting your password.</li>
        <li>To check age limits.</li>
        <li>To keep accounts safe and look into misuse.</li>
    </ul>

    <h2>3. Who can see it</h2>
    <ul>
        <li>Owners and administrators of an organisation or institution see the name, email address and role of its staff.</li>
        <li>Authorised CampusStay staff can see accounts, to give support and prevent misuse. Only the most senior can read the security log.</li>
        <li>Companies that run our servers or email may process data for us. We also share data when the law requires it.</li>
    </ul>
    <p>We do not sell your information.</p>

    <h2>4. Cookies</h2>
    <p>We use only the cookies needed to keep you signed in and to protect forms. We do not use advertising or tracking cookies.</p>

    <h2>5. Your choices</h2>
    <ul>
        <li>You can change your name and email address on your profile page. Write to us to correct anything else, or to ask for a copy of your data.</li>
        <li>You can delete your account on your profile page. This removes your details, roles and record of agreement.</li>
        <li>The security log cannot be changed, so its entries remain after you delete your account. They hold your old account number, not your name or email address.</li>
    </ul>

    <h2>6. Changes</h2>
    <p>When this policy changes, we publish it here with a new version.</p>

    <h2>7. Questions</h2>
    <p>Write to <a href="mailto:{{ config('campusstay.support.email') }}" class="link">{{ config('campusstay.support.email') }}</a>.</p>
</x-layouts.page>
