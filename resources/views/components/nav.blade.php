@php
    $navItems = [
        ['label' => 'Home', 'href' => '/home',   'pattern' => 'home*'],
        ['label' => 'My Orders',    'href' => '/myorder', 'pattern' => 'myorder*'],
        ['label' => 'Billing',   'href' => '/billing','pattern' => 'billing*'],
        ['label' => 'Settings',  'href' => '/settings','pattern' => 'settings*'],
    ];
@endphp

<header class="bg-navy text-white sticky top-0 z-50 shadow-lg">
    <div class="max-w-7xl mx-auto px-5 lg:px-8">
        <div class="flex items-center justify-between h-20">

            <!-- LOGO -->
            <a href="/home" class="flex items-center gap-2">
                <span class="grid h-12 w-32 place-content-center">
                    <img src="{{ asset('images/LogoHeader.png') }}" alt="Logo">
                </span>
            </a>

            <!-- NAVIGATION -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-300">


                @php $isActive = request()->is('home*'); @endphp
                <a href="/home"
                @if ($isActive) aria-current="page" @endif
                    @class([
                        'hover:text-white transition',
                        'text-white border-b-2 border-primary py-2'=>  $isActive
                    ])>Home</a>

                @php $isActive = request()->is('myorder*'); @endphp
                <a href="/myorder/{{ session('id') }}"
                @if ($isActive) aria-current="page" @endif
                    @class([
                        'hover:text-white transition',
                        'text-white border-b-2 border-primary py-2'=>  $isActive
                    ])>My Order</a>

            </nav>

            <!-- AUTH BUTTON -->
            <div class="flex items-center">
                <a href="/logout"
                    class="flex items-center gap-2 p-2 transition-colors hover:bg-gray-50/10 rounded-lg">

                    <img
                        alt="Profile"
                        src="https://files.catbox.moe/itozf7.jpg"
                        class="size-10 rounded-full object-cover"
                    />

                    <p class="text-xs text-white">
                        <strong class="block font-medium">
                            {{ session('nama') }}
                        </strong>
                        <span class="text-gray-300">
                            {{ session('email') }}
                        </span>
                    </p>
                </a>
            </div>

        </div>
    </div>
</header>



