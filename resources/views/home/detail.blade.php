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

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 rounded-lg border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-lg border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
            <p class="mb-2 font-semibold">Terdapat kesalahan:</p>
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- DETAIL PRODUK --}}
    <div class="mt-6 grid gap-10 lg:grid-cols-2 lg:gap-16">

        {{-- GAMBAR PRODUK --}}
        <div>
            <div class="relative overflow-hidden rounded-xl bg-gray-100 dark:bg-gray-800">

                <img
                    id="ProductGalleryImage"
                    alt="{{ $katalog->name }}"
                    src="{{ $katalog->image }}"
                    class="aspect-square w-full object-cover"
                >

                <div class="absolute left-4 top-4 rounded-full bg-white px-3 py-1.5 text-xs font-semibold text-primary shadow-sm">
                    {{ $katalog->category }}
                </div>

            </div>
        </div>


        {{-- INFORMASI PRODUK --}}
        <div>

            <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-emerald-700">
                <span class="text-sm">{{ $katalog->category }}</span>
            </span>

            <h1 class="mt-3 text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-white">
                {{ $katalog->name }}
            </h1>

            <h2 class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                {{ $katalog->brand }} {{ $katalog->model }}
            </h2>

            <p class="mt-4 text-2xl font-bold text-gray-900 dark:text-white">
                Rp{{ number_format($katalog->price_per_day, 0, ',', '.') }}

                <span class="text-xs font-normal text-gray-400">
                    / 24 jam
                </span>
            </p>

            <p class="mt-4 leading-relaxed text-gray-600 dark:text-gray-300">
                {{ $katalog->description }}
            </p>


            {{-- FORM PEMESANAN --}}
            <form action="{{ route('make-order.store') }}" method="POST" class="mt-8">

                @csrf

                {{-- ID PRODUK OTOMATIS --}}
                <input
                    type="hidden"
                    name="items[0][product_id]"
                    value="{{ $katalog->id }}"
                >


                {{-- TANGGAL SEWA --}}
                <div class="border-t border-gray-200 pt-6 dark:border-gray-700">

                    <h2 class="mb-4 text-base font-semibold text-gray-900 dark:text-white">
                        Periode Penyewaan
                    </h2>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Tanggal Mulai *
                            </label>

                            <input
                                type="date"
                                name="start_date"
                                value="{{ old('start_date', date('Y-m-d')) }}"
                                min="{{ date('Y-m-d') }}"
                                required
                                class="h-11 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-primary focus:ring-primary dark:border-gray-600 dark:bg-gray-900 dark:text-white"
                            >
                        </div>

                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Tanggal Selesai *
                            </label>

                            <input
                                type="date"
                                name="end_date"
                                value="{{ old('end_date', date('Y-m-d')) }}"
                                min="{{ date('Y-m-d') }}"
                                required
                                class="h-11 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-800 focus:border-primary focus:ring-primary dark:border-gray-600 dark:bg-gray-900 dark:text-white"
                            >
                        </div>

                    </div>
                </div>


                {{-- JUMLAH BARANG --}}
                <div class="mt-6">

                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Jumlah Barang
                    </label>

                    <div class="flex items-center gap-2">

                        <button
                            type="button"
                            id="btn-minus"
                            class="flex size-10 items-center justify-center rounded-lg border border-gray-300 text-lg text-gray-600 hover:bg-gray-100 dark:border-gray-600 dark:text-white dark:hover:bg-gray-800"
                        >
                            &minus;
                        </button>

                        <input
                            type="number"
                            name="items[0][quantity]"
                            id="Quantity"
                            value="{{ old('items.0.quantity', 1) }}"
                            min="1"
                            max="{{ $katalog->stock }}"
                            required
                            class="h-10 w-20 rounded-lg border border-gray-300 bg-white text-center text-sm text-gray-800 dark:border-gray-600 dark:bg-gray-900 dark:text-white"
                        >

                        <button
                            type="button"
                            id="btn-plus"
                            class="flex size-10 items-center justify-center rounded-lg border border-gray-300 text-lg text-gray-600 hover:bg-gray-100 dark:border-gray-600 dark:text-white dark:hover:bg-gray-800"
                        >
                            &plus;
                        </button>

                    </div>

                    <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                        Stok tersedia: {{ $katalog->stock }}
                    </p>

                </div>


                {{-- TOMBOL SEWA --}}
                <button
                    type="submit"
                    @disabled($katalog->stock < 1)
                    class="mt-8 w-full rounded-lg bg-emerald-700 px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-emerald-800 disabled:cursor-not-allowed disabled:bg-gray-400"
                >
                    {{ $katalog->stock < 1 ? 'Stok Habis' : 'Sewa Sekarang' }}
                </button>

            </form>


            {{-- SPESIFIKASI PRODUK --}}
            @php
                $rawSpecs = $katalog->specifications ?? [];
                $specs = is_array($rawSpecs)
                    ? $rawSpecs
                    : (json_decode($rawSpecs, true) ?? []);
            @endphp

            <div class="mt-8 border-t border-gray-200 pt-6 dark:border-gray-700">

                <h2 class="mb-4 text-base font-semibold text-gray-900 dark:text-white">
                    Spesifikasi Produk
                </h2>

                <ul class="space-y-3 text-sm text-gray-600 dark:text-gray-300">

                    @forelse ($specs as $key => $value)

                        <li class="flex items-start gap-2">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                class="mt-0.5 size-4 shrink-0 text-emerald-600"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M4.5 12.75l6 6 9-13.5"
                                />
                            </svg>

                            <span>
                                {{ str($key)->replace('_', ' ')->title() }} :

                                @if (is_array($value))
                                    {{ implode(', ', $value) }}
                                @else
                                    {{ $value }}
                                @endif
                            </span>

                        </li>

                    @empty

                        <li>Spesifikasi belum tersedia.</li>

                    @endforelse

                </ul>

            </div>

        </div>

    </div>


    {{-- REKOMENDASI PRODUK --}}
    <div class="mt-16">

        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
            Rekomendasi Item Lain
        </h2>

        <div class="mt-6 grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 lg:grid-cols-4">

            @foreach ($rekomendasi as $product)

                <article class="group relative">

                    <div class="overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-800">

                        <img
                            alt="{{ $product->name }}"
                            src="{{ $product->image }}"
                            class="aspect-square w-full object-cover transition duration-500 group-hover:scale-105"
                        >

                    </div>

                    <h3 class="mt-3 text-sm font-medium text-gray-900 dark:text-white">

                        <a
                            href="{{ url('/det/' . $product->id) }}"
                            class="hover:text-emerald-600"
                        >
                            {{ $product->name }}
                        </a>

                    </h3>

                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Rp{{ number_format($product->price, 0, ',', '.') }}/hari
                    </p>

                </article>

            @endforeach

        </div>

    </div>

</main>




<script>
    const inputQty = document.getElementById('Quantity');
    const btnMinus = document.getElementById('btn-minus');
    const btnPlus = document.getElementById('btn-plus');

    btnMinus.addEventListener('click', () => {
        let currentValue = parseInt(inputQty.value) || 1;
        if (currentValue > 1) { // Mencegah angka menjadi 0 atau negatif
        inputQty.value = currentValue - 1;
        }
    });

    btnPlus.addEventListener('click', () => {
        let currentValue = parseInt(inputQty.value) || 0;
        inputQty.value = currentValue + 1;
    });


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
