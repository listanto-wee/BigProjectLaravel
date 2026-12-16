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
<body>
<x-nav />




<main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8">
  <nav aria-label="Breadcrumb">
    <ol class="flex flex-wrap items-center gap-1 text-xs text-gray-500 dark:text-gray-400">
      <li><a href="#" class="hover:text-gray-800 dark:hover:text-gray-100">Home</a></li>
      <li aria-hidden="true">/</li>
      <li>
        <a href="#" class="hover:text-gray-800 dark:hover:text-gray-100"
          >Tents &amp; shelters</a
        >
      </li>
      <li aria-hidden="true">/</li>
      <li aria-current="page" class="text-gray-800 dark:text-gray-100">
        Kestrel 2P Ultralight
      </li>
    </ol>
  </nav>

  <div class="mt-6 grid gap-10 lg:grid-cols-2 lg:gap-16">
    <div>
      <div class="overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-800">
        <img
          id="ProductGalleryImage"
          alt="Kestrel 2P Ultralight tent pitched on a ridgeline at dawn"
          src="https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&q=80&w=1200"
          class="aspect-square w-full object-cover"
        />
      </div>

      <ul class="mt-3 grid grid-cols-4 gap-3">
        <li>
          <button
            type="button"
            aria-pressed="true"
            data-gallery-image="https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&q=80&w=1200"
            data-gallery-alt="Kestrel 2P Ultralight tent pitched on a ridgeline at dawn"
            class="overflow-hidden rounded-md aria-pressed:ring-2 aria-pressed:ring-emerald-700 aria-pressed:ring-offset-2 dark:aria-pressed:ring-emerald-200"
          >
            <span class="sr-only">Show ridgeline photo</span>
            <img
              alt=""
              src="https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&q=80&w=200"
              class="aspect-square w-full object-cover"
            />
          </button>
        </li>
        <li>
          <button
            type="button"
            aria-pressed="false"
            data-gallery-image="https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&q=80&w=1200"
            data-gallery-alt="Kestrel 2P Ultralight interior showing double-wall construction"
            class="overflow-hidden rounded-md aria-pressed:ring-2 aria-pressed:ring-emerald-700 aria-pressed:ring-offset-2 dark:aria-pressed:ring-emerald-200"
          >
            <span class="sr-only">Show interior photo</span>
            <img
              alt=""
              src="https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&q=80&w=200"
              class="aspect-square w-full object-cover"
            />
          </button>
        </li>
        <li>
          <button
            type="button"
            aria-pressed="false"
            data-gallery-image="https://images.unsplash.com/photo-1445308394109-4ec2920981b1?auto=format&fit=crop&q=80&w=1200"
            data-gallery-alt="Kestrel 2P Ultralight packed down into its stuff sack"
            class="overflow-hidden rounded-md aria-pressed:ring-2 aria-pressed:ring-emerald-700 aria-pressed:ring-offset-2 dark:aria-pressed:ring-emerald-200"
          >
            <span class="sr-only">Show packed photo</span>
            <img
              alt=""
              src="https://images.unsplash.com/photo-1445308394109-4ec2920981b1?auto=format&fit=crop&q=80&w=200"
              class="aspect-square w-full object-cover"
            />
          </button>
        </li>
        <li>
          <button
            type="button"
            aria-pressed="false"
            data-gallery-image="https://images.unsplash.com/photo-1487730116645-74489c95b41b?auto=format&fit=crop&q=80&w=1200"
            data-gallery-alt="Kestrel 2P Ultralight with the storm fly pitched in wind"
            class="overflow-hidden rounded-md aria-pressed:ring-2 aria-pressed:ring-emerald-700 aria-pressed:ring-offset-2 dark:aria-pressed:ring-emerald-200"
          >
            <span class="sr-only">Show storm-fly photo</span>
            <img
              alt=""
              src="https://images.unsplash.com/photo-1487730116645-74489c95b41b?auto=format&fit=crop&q=80&w=200"
              class="aspect-square w-full object-cover"
            />
          </button>
        </li>
      </ul>
    </div>

    <div>
      <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl dark:text-white">
        Kestrel 2P Ultralight
      </h1>

      <a href="#reviews" class="mt-2 flex items-center gap-2">
        <span class="flex items-center gap-0.5 text-amber-500 dark:text-amber-400">
          <span class="sr-only">Rated 4 out of 5 stars</span>
          <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 20 20"
            fill="currentColor"
            class="size-4"
            aria-hidden="true"
          >
            <path
              d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z"
            />
          </svg>
          <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 20 20"
            fill="currentColor"
            class="size-4"
            aria-hidden="true"
          >
            <path
              d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z"
            />
          </svg>
          <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 20 20"
            fill="currentColor"
            class="size-4"
            aria-hidden="true"
          >
            <path
              d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z"
            />
          </svg>
          <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 20 20"
            fill="currentColor"
            class="size-4"
            aria-hidden="true"
          >
            <path
              d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z"
            />
          </svg>
          <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 20 20"
            fill="currentColor"
            class="size-4 text-gray-200 dark:text-gray-700"
            aria-hidden="true"
          >
            <path
              d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z"
            />
          </svg>
        </span>
        <span class="text-sm text-gray-500 underline underline-offset-2 dark:text-gray-400"
          >126 reviews</span
        >
      </a>

      <p class="mt-4 text-2xl font-medium text-gray-900 dark:text-white">$389.00</p>

      <p class="mt-4 text-gray-600 dark:text-gray-300">
        A freestanding 2-person shelter built for three-season trips where every gram in the
        pack has to earn its place. Double-wall construction sheds condensation without
        sacrificing the 1.4kg trail weight.
      </p>

      <fieldset class="mt-6">
        <legend class="text-sm font-medium text-gray-900 dark:text-white">
          Colour<span aria-hidden="true">:</span>
          <span
            data-colour-name
            aria-hidden="true"
            class="font-normal text-gray-600 dark:text-gray-300"
            >Moss green</span
          >
        </legend>
        <div class="mt-2 flex items-center gap-2">
          <label
            class="size-8 cursor-pointer rounded-full bg-emerald-700 ring-2 ring-transparent ring-offset-2 not-has-checked:hover:ring-gray-300 has-checked:ring-emerald-700 has-focus-visible:outline-2 has-focus-visible:outline-offset-4 has-focus-visible:outline-gray-900 dark:not-has-checked:hover:ring-gray-600 dark:has-checked:ring-emerald-200 dark:has-focus-visible:outline-gray-50"
          >
            <input type="radio" name="colour" value="Moss green" class="sr-only" checked />
            <span class="sr-only">Moss green</span>
          </label>

          <label
            class="size-8 cursor-pointer rounded-full bg-gray-500 ring-2 ring-transparent ring-offset-2 not-has-checked:hover:ring-gray-300 has-checked:ring-emerald-700 has-focus-visible:outline-2 has-focus-visible:outline-offset-4 has-focus-visible:outline-gray-900 dark:not-has-checked:hover:ring-gray-600 dark:has-checked:ring-emerald-200 dark:has-focus-visible:outline-gray-50"
          >
            <input type="radio" name="colour" value="Slate grey" class="sr-only" />
            <span class="sr-only">Slate grey</span>
          </label>

          <label
            class="size-8 cursor-pointer rounded-full bg-orange-600 ring-2 ring-transparent ring-offset-2 not-has-checked:hover:ring-gray-300 has-checked:ring-emerald-700 has-focus-visible:outline-2 has-focus-visible:outline-offset-4 has-focus-visible:outline-gray-900 dark:not-has-checked:hover:ring-gray-600 dark:has-checked:ring-emerald-200 dark:has-focus-visible:outline-gray-50"
          >
            <input type="radio" name="colour" value="Burnt orange" class="sr-only" />
            <span class="sr-only">Burnt orange</span>
          </label>
        </div>
      </fieldset>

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
          Add to cart
        </button>
      </div>

      <ul
        class="mt-6 space-y-2 border-t border-gray-200 pt-6 text-sm text-gray-600 dark:border-gray-700 dark:text-gray-300"
      >
        <li class="flex items-center gap-2">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            fill="none"
            stroke-width="1.5"
            stroke="currentColor"
            class="size-4 text-emerald-700 dark:text-emerald-200"
            aria-hidden="true"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
          </svg>
          In stock &mdash; ships within 2 business days
        </li>
        <li class="flex items-center gap-2">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            fill="none"
            stroke-width="1.5"
            stroke="currentColor"
            class="size-4 text-emerald-700 dark:text-emerald-200"
            aria-hidden="true"
          >
            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
          </svg>
          Free returns within 30 days
        </li>
      </ul>
    </div>
  </div>

  <div class="mt-16">
    <div class="overflow-x-auto border-b border-gray-200 dark:border-gray-700">
      <div role="tablist" aria-label="Product information" class="flex w-max gap-6">
        <button
          type="button"
          id="tab-description"
          role="tab"
          aria-selected="true"
          aria-controls="description"
          tabindex="0"
          class="-mb-px shrink-0 border-b-2 border-transparent px-1 py-3 text-sm font-medium text-gray-600 hover:border-gray-300 hover:text-gray-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 aria-selected:border-emerald-700 aria-selected:text-emerald-700 dark:text-gray-300 dark:hover:border-gray-600 dark:hover:text-white dark:focus-visible:outline-emerald-200 dark:aria-selected:border-emerald-200 dark:aria-selected:text-emerald-200"
        >
          Description
        </button>
        <button
          type="button"
          id="tab-shipping"
          role="tab"
          aria-selected="false"
          aria-controls="shipping"
          tabindex="-1"
          class="-mb-px shrink-0 border-b-2 border-transparent px-1 py-3 text-sm font-medium text-gray-600 hover:border-gray-300 hover:text-gray-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 aria-selected:border-emerald-700 aria-selected:text-emerald-700 dark:text-gray-300 dark:hover:border-gray-600 dark:hover:text-white dark:focus-visible:outline-emerald-200 dark:aria-selected:border-emerald-200 dark:aria-selected:text-emerald-200"
        >
          Shipping &amp; returns
        </button>
        <button
          type="button"
          id="tab-reviews"
          role="tab"
          aria-selected="false"
          aria-controls="reviews"
          tabindex="-1"
          class="-mb-px shrink-0 border-b-2 border-transparent px-1 py-3 text-sm font-medium text-gray-600 hover:border-gray-300 hover:text-gray-900 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 aria-selected:border-emerald-700 aria-selected:text-emerald-700 dark:text-gray-300 dark:hover:border-gray-600 dark:hover:text-white dark:focus-visible:outline-emerald-200 dark:aria-selected:border-emerald-200 dark:aria-selected:text-emerald-200"
        >
          Reviews (126)
        </button>
      </div>
    </div>

    <div
      id="description"
      role="tabpanel"
      aria-labelledby="tab-description"
      class="mt-6 max-w-2xl text-gray-600 dark:text-gray-300"
    >
      <p>
        The Kestrel uses a single-hub aluminium pole set that pitches in under four minutes,
        even with cold hands. Colour-coded clips and a symmetrical fly mean there's only one way
        to get it wrong, and it's hard to.
      </p>

      <ul class="mt-4 grid grid-cols-2 gap-x-6 gap-y-2 text-sm">
        <li>
          <span class="text-gray-500 dark:text-gray-400">Packed weight</span> &middot; 1.4kg
        </li>
        <li>
          <span class="text-gray-500 dark:text-gray-400">Floor area</span> &middot; 2.7m&sup2;
        </li>
        <li>
          <span class="text-gray-500 dark:text-gray-400">Peak height</span> &middot; 104cm
        </li>
        <li>
          <span class="text-gray-500 dark:text-gray-400">Season rating</span> &middot; 3-season
        </li>
      </ul>
    </div>

    <div
      id="shipping"
      role="tabpanel"
      aria-labelledby="tab-shipping"
      hidden
      class="mt-6 max-w-2xl text-gray-600 dark:text-gray-300"
    >
      <p>
        Ships within 2 business days from our EU and US warehouses. Free returns within 30 days
        if it hasn't been pitched outside &mdash; unused, tags on, original packaging.
      </p>

      <ul class="mt-4 grid grid-cols-2 gap-x-6 gap-y-2 text-sm">
        <li>
          <span class="text-gray-500 dark:text-gray-400">Delivery</span> &middot; 2&ndash;4
          business days
        </li>
        <li>
          <span class="text-gray-500 dark:text-gray-400">Returns window</span> &middot; 30 days
        </li>
        <li><span class="text-gray-500 dark:text-gray-400">Warranty</span> &middot; 2 years</li>
        <li>
          <span class="text-gray-500 dark:text-gray-400">Repair kit</span> &middot; Included
        </li>
      </ul>
    </div>

    <div
      id="reviews"
      role="tabpanel"
      aria-labelledby="tab-reviews"
      hidden
      class="mt-6 max-w-2xl scroll-mt-20"
    >
      <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Reviews</h2>
        <span class="text-sm text-gray-500 dark:text-gray-400"
          >4.6 average from 126 reviews</span
        >
      </div>

      <ul class="mt-6 space-y-4">
        <li class="rounded-lg border border-gray-200 p-6 dark:border-gray-700">
          <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-0.5 text-amber-500 dark:text-amber-400">
              <span class="sr-only">Rated 4 out of 5 stars</span>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 20 20"
                fill="currentColor"
                class="size-4"
                aria-hidden="true"
              >
                <path
                  d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 20 20"
                fill="currentColor"
                class="size-4"
                aria-hidden="true"
              >
                <path
                  d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 20 20"
                fill="currentColor"
                class="size-4"
                aria-hidden="true"
              >
                <path
                  d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 20 20"
                fill="currentColor"
                class="size-4"
                aria-hidden="true"
              >
                <path
                  d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z"
                />
              </svg>
              <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 20 20"
                fill="currentColor"
                class="size-4 text-gray-200 dark:text-gray-700"
                aria-hidden="true"
              >
                <path
                  d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z"
                />
              </svg>
            </div>

            <span
              class="inline-flex items-center gap-1 text-xs font-medium text-emerald-700 dark:text-emerald-200"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 20 20"
                fill="currentColor"
                class="size-3.5"
                aria-hidden="true"
              >
                <path
                  fill-rule="evenodd"
                  d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z"
                  clip-rule="evenodd"
                />
              </svg>
              Verified purchase
            </span>
          </div>

          <p class="mt-3 text-sm font-medium text-gray-900 dark:text-white">
            Kept us dry through a week of rain
          </p>
          <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
            Pitched this in a downpour at 6,000ft and stayed dry all night. Poles are
            colour-coded so it went up in under four minutes even in the wind.
          </p>
          <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
            Freya Lindqvist &middot; 3 weeks ago
          </p>
        </li>

        <li class="rounded-lg border border-gray-200 p-6 dark:border-gray-700">
          <div class="flex items-center gap-0.5 text-amber-500 dark:text-amber-400">
            <span class="sr-only">Rated 3 out of 5 stars</span>
            <svg
              xmlns="http://www.w3.org/2000/svg"
              viewBox="0 0 20 20"
              fill="currentColor"
              class="size-4"
              aria-hidden="true"
            >
              <path
                d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z"
              />
            </svg>
            <svg
              xmlns="http://www.w3.org/2000/svg"
              viewBox="0 0 20 20"
              fill="currentColor"
              class="size-4"
              aria-hidden="true"
            >
              <path
                d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z"
              />
            </svg>
            <svg
              xmlns="http://www.w3.org/2000/svg"
              viewBox="0 0 20 20"
              fill="currentColor"
              class="size-4"
              aria-hidden="true"
            >
              <path
                d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z"
              />
            </svg>
            <svg
              xmlns="http://www.w3.org/2000/svg"
              viewBox="0 0 20 20"
              fill="currentColor"
              class="size-4 text-gray-200 dark:text-gray-700"
              aria-hidden="true"
            >
              <path
                d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z"
              />
            </svg>
            <svg
              xmlns="http://www.w3.org/2000/svg"
              viewBox="0 0 20 20"
              fill="currentColor"
              class="size-4 text-gray-200 dark:text-gray-700"
              aria-hidden="true"
            >
              <path
                d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z"
              />
            </svg>
          </div>

          <p class="mt-3 text-sm font-medium text-gray-900 dark:text-white">
            Good pack, straps run narrow
          </p>
          <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">
            Compression straps and the hip belt are excellent, but the shoulder straps dug in on
            longer days. Sizing up helped.
          </p>
          <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
            Owen Baptiste &middot; 2 months ago
          </p>
        </li>
      </ul>
    </div>
  </div>

  <div class="mt-16">
    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">You might also like</h2>

    <ul class="mt-6 grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-4">
      <li>
        <article
          class="group relative rounded-lg has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-emerald-700 dark:has-[a:focus-visible]:outline-emerald-200"
        >
          <div class="overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-800">
            <img
              alt=""
              src="https://images.unsplash.com/photo-1504851149312-7a075b496cc7?auto=format&fit=crop&q=80&w=600"
              class="aspect-square w-full object-cover transition duration-500 group-hover:scale-105"
            />
          </div>
          <h3 class="mt-3 text-sm font-medium text-gray-900 dark:text-white">
            <a
              href="#"
              class="after:absolute after:inset-0 focus-visible:outline-2 focus-visible:outline-transparent"
              >Cairn 1P Solo</a
            >
          </h3>
          <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">$329</p>
        </article>
      </li>

      <li>
        <article
          class="group relative rounded-lg has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-emerald-700 dark:has-[a:focus-visible]:outline-emerald-200"
        >
          <div class="overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-800">
            <img
              alt=""
              src="https://images.unsplash.com/photo-1517824806704-9040b037703b?auto=format&fit=crop&q=80&w=600"
              class="aspect-square w-full object-cover transition duration-500 group-hover:scale-105"
            />
          </div>
          <h3 class="mt-3 text-sm font-medium text-gray-900 dark:text-white">
            <a
              href="#"
              class="after:absolute after:inset-0 focus-visible:outline-2 focus-visible:outline-transparent"
              >Ridgeline 3P Family</a
            >
          </h3>
          <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">$419</p>
        </article>
      </li>

      <li>
        <article
          class="group relative rounded-lg has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-emerald-700 dark:has-[a:focus-visible]:outline-emerald-200"
        >
          <div class="overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-800">
            <img
              alt=""
              src="https://images.unsplash.com/photo-1445308394109-4ec2920981b1?auto=format&fit=crop&q=80&w=600"
              class="aspect-square w-full object-cover transition duration-500 group-hover:scale-105"
            />
          </div>
          <h3 class="mt-3 text-sm font-medium text-gray-900 dark:text-white">
            <a
              href="#"
              class="after:absolute after:inset-0 focus-visible:outline-2 focus-visible:outline-transparent"
              >Hollow 1P Bivy</a
            >
          </h3>
          <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">$219</p>
        </article>
      </li>

      <li>
        <article
          class="group relative rounded-lg has-[a:focus-visible]:outline-2 has-[a:focus-visible]:outline-offset-4 has-[a:focus-visible]:outline-emerald-700 dark:has-[a:focus-visible]:outline-emerald-200"
        >
          <div class="overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-800">
            <img
              alt=""
              src="https://images.unsplash.com/photo-1487730116645-74489c95b41b?auto=format&fit=crop&q=80&w=600"
              class="aspect-square w-full object-cover transition duration-500 group-hover:scale-105"
            />
          </div>
          <h3 class="mt-3 text-sm font-medium text-gray-900 dark:text-white">
            <a
              href="#"
              class="after:absolute after:inset-0 focus-visible:outline-2 focus-visible:outline-transparent"
              >Summit 2P Storm</a
            >
          </h3>
          <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">$589</p>
        </article>
      </li>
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
