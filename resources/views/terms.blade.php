@extends('layouts.app')

@section('title', 'Terms & Conditions')

@section('content')
<div class="max-w-4xl mx-auto bg-white shadow-md rounded-lg p-8 mt-6 mb-12">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Terms & Conditions</h1>
    <p class="text-sm text-gray-500 mb-6">Version {{ config('campusstay.legal.terms') }}</p>
    <p class="text-gray-600 mb-8">
        By accessing and using CampusStay, you agree to comply with the following terms and conditions.
        Please read them carefully before using our services.
    </p>

    <h2 class="text-xl font-semibold text-gray-700 mt-6 mb-3">1. Acceptance of Terms</h2>
    <p class="text-gray-600 mb-4">
        By registering or using CampusStay, you acknowledge that you have read, understood, and agree to be bound by these Terms & Conditions.
    </p>

    <h2 class="text-xl font-semibold text-gray-700 mt-6 mb-3">2. User Responsibilities</h2>
    <ul class="list-disc list-inside text-gray-600 mb-4">
        <li>You must provide accurate and complete information during registration.</li>
        <li>You are responsible for maintaining the confidentiality of your account credentials.</li>
        <li>You agree not to misuse the platform for fraudulent or illegal activities.</li>
    </ul>

    <h2 class="text-xl font-semibold text-gray-700 mt-6 mb-3">3. Property Listings</h2>
    <p class="text-gray-600 mb-4">
        Landlords are responsible for the accuracy of property details. CampusStay reserves the right to reject or remove listings that violate our policies.
    </p>

    <h2 class="text-xl font-semibold text-gray-700 mt-6 mb-3">4. Communication</h2>
    <p class="text-gray-600 mb-4">
        Students and landlords must provide valid contact information. Communication through CampusStay should remain respectful and professional.
    </p>

    <h2 class="text-xl font-semibold text-gray-700 mt-6 mb-3">5. Privacy Policy</h2>
    <p class="text-gray-600 mb-4">
        Your data will be handled in accordance with our Privacy Policy. We do not sell or share personal information with third parties without consent.
    </p>

    <h2 class="text-xl font-semibold text-gray-700 mt-6 mb-3">6. Limitation of Liability</h2>
    <p class="text-gray-600 mb-4">
        CampusStay acts as a platform to connect students and landlords. We are not liable for disputes, damages, or losses arising from property rentals.
    </p>

    <h2 class="text-xl font-semibold text-gray-700 mt-6 mb-3">7. Amendments</h2>
    <p class="text-gray-600 mb-4">
        CampusStay reserves the right to update these Terms & Conditions at any time. Continued use of the platform constitutes acceptance of the updated terms.
    </p>

    <h2 class="text-xl font-semibold text-gray-700 mt-6 mb-3">8. Governing Law</h2>
    <p class="text-gray-600 mb-4">
        These Terms & Conditions shall be governed by and construed in accordance with the laws of Zimbabwe.
    </p>

    <p class="text-gray-600 mt-8">
        If you have any questions regarding these Terms & Conditions, please contact us at
        <a href="mailto:support@campusstay.com" class="text-blue-600 hover:underline">support@campusstay.com</a>.
    </p>
</div>
@endsection
