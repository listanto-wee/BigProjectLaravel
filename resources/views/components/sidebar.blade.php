@php
    $navItems = [
        ['label' => 'Dashboard', 'href' => '/dash',   'pattern' => 'dash*'],
        ['label' => 'Orders',    'href' => '/orders', 'pattern' => 'orders*'],
        ['label' => 'Calendar',   'href' => '/calendar','pattern' => 'calendar*'],
        ['label' => 'Customer',  'href' => '/customers','pattern' => 'customer*'],
        ['label' => 'Inventaris',  'href' => '/inventaris','pattern' => 'inventaris*'],
    ];
@endphp

<div class="group flex min-h-screen">
  <div
    data-sidebar-overlay
    aria-hidden="true"
    class="fixed inset-0 z-30 hidden bg-gray-900/50 max-lg:group-data-[sidebar=open]:block dark:bg-black/60"
  ></div>

  <div
    id="app-sidebar"
    class="fixed inset-y-0 start-0 z-40 flex w-64 -translate-x-full flex-col justify-between overflow-y-auto border-e border-gray-200 bg-white transition-[transform,visibility] duration-300 group-data-[sidebar=open]:translate-x-0 max-lg:invisible max-lg:group-data-[sidebar=open]:visible lg:static lg:shrink-0 lg:translate-x-0 max-lg:rtl:translate-x-full max-lg:rtl:group-data-[sidebar=open]:translate-x-0 dark:border-gray-700 dark:bg-gray-900"
  >
    <div class="p-4">
      <span class="grid h-12 w-32 place-content-center">
        <img src="{{ asset('images/LogoHeader.png') }}" alt="Logo">
      </span>

      <nav aria-label="Main" class="mt-4">
        <ul class="space-y-1">
          @foreach ($navItems as $item)
            @php $isActive = request()->is($item['pattern']); @endphp
            <li>
              <a
                href="{{ $item['href'] }}"
                @if ($isActive) aria-current="page" @endif
                @class([
                  'block rounded-lg px-4 py-2 text-sm font-medium transition-colors',
                  'bg-gray-100 text-gray-900 dark:bg-gray-800 dark:text-white' => $isActive,
                  'text-gray-600 hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white' => ! $isActive,
                ])
              >
                {{ $item['label'] }}
              </a>
            </li>
          @endforeach
        </ul>
      </nav>
    </div>

    <div class="sticky inset-x-0 bottom-0 border-t border-gray-200 dark:border-gray-700">
      <a
        href="/logout"
        class="flex items-center gap-2 bg-white p-4 transition-colors hover:bg-gray-50 dark:bg-gray-900 dark:hover:bg-gray-800"
      >
        <img
          alt="{{ session('nama', 'User') }}"
          src="https://files.catbox.moe/itozf7.jpg"
          class="size-10 rounded-full object-cover"
        />

        <p class="text-xs text-gray-900 dark:text-white">
          <strong class="block font-medium">{{ session('nama') }}</strong>
          <span class="text-gray-600 dark:text-gray-300">{{ session('email') }}</span>
        </p>
      </a>
    </div>
  </div>
</div>
