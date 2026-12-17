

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
      <span
        class="grid h-12 w-32 place-content-center"
        >
        <img src="{{ asset('images/LogoHeader.png') }}" alt="Logo">

        </span
      >

      <nav aria-label="Main" class="mt-4">
        <ul class="space-y-1">
          <li>
            <a
              href="/dash"
              aria-current="page"
              class="block rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-900 dark:bg-gray-800 dark:text-white"
              >Dashboard</a
            >
          </li>
          <li>
            <a
              href="{{ route('customers.index') }}"
              class="block rounded-lg px-4 py-2 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white"
              >Customers</a
            >
          </li>
          <li>
            <a
              href="#"
              class="block rounded-lg px-4 py-2 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white"
              >Orders</a
            >
          </li>
          <li>
            <a
              href="#"
              class="block rounded-lg px-4 py-2 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white"
              >Billing</a
            >
          </li>
          <li>
            <a
              href="#"
              class="block rounded-lg px-4 py-2 text-sm font-medium text-gray-600 transition-colors hover:bg-gray-100 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-800 dark:hover:text-white"
              >Settings</a
            >
          </li>
        </ul>
      </nav>
    </div>

    <div class="sticky inset-x-0 bottom-0 border-t border-gray-200 dark:border-gray-700">
      <a
        href="/logout"
        class="flex items-center gap-2 bg-white p-4 transition-colors hover:bg-gray-50 dark:bg-gray-900 dark:hover:bg-gray-800"
      >
        <img
          alt="/logout"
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

<script>
  const sidebarToggle = document.getElementById('sidebar-toggle')
  const sidebarPanel = document.getElementById('app-sidebar')
  const sidebarOverlay = document.querySelector('[data-sidebar-overlay]')

  function setSidebarOpen(isOpen) {
    document.body.dataset.sidebar = isOpen ? 'open' : 'closed'
    sidebarToggle.setAttribute('aria-expanded', String(isOpen))

    if (isOpen) {
      requestAnimationFrame(() =>
        requestAnimationFrame(() => sidebarPanel.querySelector('a')?.focus()),
      )
    }
  }

  sidebarToggle.addEventListener('click', () => {
    setSidebarOpen(sidebarToggle.getAttribute('aria-expanded') !== 'true')
  })

  sidebarOverlay.addEventListener('click', () => setSidebarOpen(false))

  globalThis.matchMedia('(min-width: 64rem)').addEventListener('change', (mediaEvent) => {
    if (mediaEvent.matches) {
      setSidebarOpen(false)
    }
  })

  document.addEventListener('keydown', (keyboardEvent) => {
    if (keyboardEvent.key === 'Escape' && document.body.dataset.sidebar === 'open') {
      setSidebarOpen(false)
      sidebarToggle.focus()
    }
  })
</script>
