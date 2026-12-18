<x-layouts.public>
    <section class="grid bg-navy-800 text-white md:grid-cols-2">
        <div class="flex md:justify-end">
            <div class="w-full px-4 py-14 sm:px-6 md:max-w-xl md:py-24 md:pr-12">
                <h1 class="text-4xl font-bold leading-tight sm:text-5xl">Student accommodation in Zimbabwe</h1>
                <p class="mt-5 max-w-md text-lg text-navy-100">
                    CampusStay is being built to help students find a place to live near campus. Property search is not open yet, but you can set up your account now.
                </p>
                <div class="mt-8">
                    @guest
                        <x-button :href="route('register')">Create account</x-button>
                    @else
                        <x-button :href="route('dashboard')">Go to my dashboard</x-button>
                    @endguest
                </div>
            </div>
        </div>
        <div class="flex items-center justify-center bg-white px-8 py-10 md:px-12">
            <img src="{{ asset('images/mark.webp') }}" alt="" width="456" height="329" class="h-auto w-full max-w-[14rem] md:max-w-md">
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 md:py-16">
        <h2 class="text-2xl font-bold text-navy-800 sm:text-3xl">What you can do today</h2>
        <div class="mt-8 grid gap-8 md:grid-cols-3">
            <div>
                <h3 class="text-lg font-bold text-navy-800">Students</h3>
                <p class="mt-2">Create an account and confirm your email, so you are ready when search and applications open.</p>
            </div>
            <div>
                <h3 class="text-lg font-bold text-navy-800">Landlords and residences</h3>
                <p class="mt-2">Register as a landlord and invite the people who help you manage your property. Adding properties comes later.</p>
            </div>
            <div>
                <h3 class="text-lg font-bold text-navy-800">Universities and colleges</h3>
                <p class="mt-2"><a href="{{ route('contact') }}" class="link">Contact us</a> to talk about accommodation for your students.</p>
            </div>
        </div>
    </section>
</x-layouts.public>
