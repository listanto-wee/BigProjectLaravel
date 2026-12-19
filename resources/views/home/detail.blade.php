<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <x-favicon />
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: '#111727',
                        primary: '#3049D8',
                        secondary: '#5269EC',
                        soft: '#F4F6FC',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-950 text-white">
<x-nav />




<main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8">


  <div class="mt-6 grid gap-10 lg:grid-cols-2 lg:gap-16">
    <div>
      <div class="overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-800">
        <img
          id="ProductGalleryImage"
          alt="{{ $katalog['name'] }}"
          src="{{ $katalog['image'] }}"
          class="aspect-square w-full object-cover"
        />
        <div class="absolute top-4 left-4 bg-white text-primary text-xs font-semibold px-3 py-1.5 rounded-full shadow-sm">kamera </div>
        <h2 ></h2>

      </div>
    </div>
<div>
    <span
        class="inline-flex items-center justify-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-emerald-700 dark:bg-emerald-700 dark:text-emerald-100">
        <p class="text-sm whitespace-nowrap">{{ $katalog['category'] }}</p>
    </span>
    <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-white">
         {{ $katalog['name'] }}
    </h1>
    <h2> {{ $katalog['brand'] }} {{ $katalog['model'] }}</h2>

      <p class="mt-4 text-2xl font-medium text-gray-900 dark:text-white">Rp.{{ $katalog['price'] }}
                                    <span class="text-xs text-gray-400 font-normal">
                                        / 24 jam
                                    </span>

      </p>

      <p class="mt-4 text-gray-600 dark:text-gray-300">
        {{ $katalog['description'] }}
      </p>



      <div class="mt-6 flex flex-wrap items-end gap-4">
        <div>
          <label for="Quantity" class="block text-sm font-medium text-gray-900 dark:text-white"
            >Quantity</label
          >
          <div class="mt-1 flex items-center gap-1">
            <button
              type="button"
              class="size-10 leading-10 text-gray-600 transition hover:opacity-75 dark:text-gray-300"
            >
              &minus;
            </button>
            <input
              type="number"
              id="Quantity"
              value="1"
              class="h-10 w-16 rounded-md border-gray-300 text-center sm:text-sm dark:border-gray-600 dark:bg-gray-900 dark:text-white"
            />
            <button
              type="button"
              class="size-10 leading-10 text-gray-600 transition hover:opacity-75 dark:text-gray-300"
            >
              &plus;
            </button>
          </div>
        </div>

        <button
          type="button"
          class="flex-1 rounded-md bg-emerald-700 px-6 py-3 text-sm font-medium text-white transition hover:bg-emerald-800 dark:bg-emerald-200 dark:text-gray-900 dark:hover:bg-emerald-100"
        >
          Sewa Sekarang
        </button>
      </div>

    @php
        $rawSpecs = $katalog->specifications ?? [];
        $specs = is_array($rawSpecs) ? $rawSpecs : (json_decode($rawSpecs, true) ?? []);
    @endphp

      <ul
        class="mt-6 space-y-2 border-t border-gray-200 pt-6 text-sm text-gray-600 dark:border-gray-700 dark:text-gray-300">
        @forelse ($specs as $key => $value)
            <li class="flex items-center gap-2">
            <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="none"
                stroke-width="1.5"
                stroke="currentColor"
                class="size-4 text-emerald-700 dark:text-emerald-200"
                aria-hidden="true">

                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
            </svg>
                {{ $key }} :
                @if (is_array($value))
                    {{ implode(', ', $value) }}
                @else
                    {{ $value }}
                @endif
            </li>
        @empty
            <li>Spesifikasi belum tersedia.</li>
        @endforelse
      </ul>
    </div>
  </div>



  <div class="mt-16">
    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">You might also like</h2>

    <ul class="mt-6 grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-4">

    @foreach ($rekomendasi as $product)
      <li>
        <article
          class="group relative rounded-lg has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-emerald-700 dark:has-[a:focus-visible]:outline-emerald-200"
        >
          <div class="overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-800">
            <img
              alt=""
              src="{{ $product->image }}"
              class="aspect-square w-full object-cover transition duration-500 group-hover:scale-105"
            />
          </div>
          <h3 class="mt-3 text-sm font-medium text-gray-900 dark:text-white">
            <a
              href="#"
              class="after:absolute after:inset-0 focus-visible:outline-2 focus-visible:outline-transparent"
              >{{ $product->name }}</a
            >
          </h3>
          <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">$329</p>
        </article>
      </li>
    @endforeach

    </ul>
  </div>
</main>



<script>
  const navToggle = document.getElementById('nav-toggle')
  const mobileNav = document.getElementById('mobile-nav')

  function setNavOpen(isOpen) {
    navToggle.setAttribute('aria-expanded', String(isOpen))
    mobileNav.hidden = !isOpen
  }

  navToggle.addEventListener('click', () => {
    setNavOpen(navToggle.getAttribute('aria-expanded') !== 'true')
  })

  document.addEventListener('keydown', (keyboardEvent) => {
    if (keyboardEvent.key === 'Escape' && !mobileNav.hidden) {
      setNavOpen(false)
      navToggle.focus()
    }
  })

  const colourName = document.querySelector('[data-colour-name]')

  document.querySelectorAll('input[name="colour"]').forEach((colourInput) => {
    colourInput.addEventListener('change', () => {
      colourName.textContent = colourInput.value
    })
  })

  const tabs = document.querySelectorAll('[role="tab"]')

  const activateTab = (tab) => {
    tabs.forEach((otherTab) => {
      const isSelected = otherTab === tab

      otherTab.setAttribute('aria-selected', String(isSelected))
      otherTab.tabIndex = isSelected ? 0 : -1

      document.getElementById(otherTab.getAttribute('aria-controls')).hidden = !isSelected
    })
  }

  tabs.forEach((tab, index) => {
    tab.addEventListener('click', () => {
      activateTab(tab)
      tab.focus()
    })

    tab.addEventListener('keydown', (event) => {
      // In a right-to-left page the first tab is on the right, so the arrows swap.
      const isRtl = getComputedStyle(tab.closest('[role="tablist"]')).direction === 'rtl'
      const step = isRtl ? -1 : 1
      const targetIndex = {
        ArrowLeft: (index - step + tabs.length) % tabs.length,
        ArrowRight: (index + step + tabs.length) % tabs.length,
        Home: 0,
        End: tabs.length - 1,
      }[event.key]

      if (targetIndex === undefined) return

      event.preventDefault()
      activateTab(tabs[targetIndex])
      tabs[targetIndex].focus()
    })
  })

  document.querySelector('a[href="#reviews"]').addEventListener('click', () => {
    activateTab(document.getElementById('tab-reviews'))
  })

  const galleryImage = document.getElementById('ProductGalleryImage')
  const galleryButtons = document.querySelectorAll('[data-gallery-image]')

  galleryButtons.forEach((button) => {
    button.addEventListener('click', () => {
      galleryButtons.forEach((otherButton) => {
        otherButton.setAttribute('aria-pressed', String(otherButton === button))
      })

      galleryImage.src = button.dataset.galleryImage
      galleryImage.alt = button.dataset.galleryAlt
    })
  })
</script>
<x-footer />
</body>
</html>
