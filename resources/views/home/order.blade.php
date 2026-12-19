<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Order {{ session('nama') }}</title>
    <x-favicon/>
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







@include('components.nav')
<div class="min-h-screen bg-[#F4F6FC]">

    <div class="max-w-7xl mx-auto px-5 lg:px-8 py-10">

        <!-- PAGE HEADER -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-[#111727]">
                    Daftar Sewaanmu
                </h1>
            </div>


        </div>

        <!-- ORDER LIST CONTAINER -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm">


@forelse ($dataorder->groupBy('order_id') as $orderId => $products)

    @php
        $order = $products->first();
        $jumlahOrder = $dataorder->groupBy('order_id');
    @endphp

    <div class="p-6 hover:bg-gray-50/70 transition">

        <!-- ORDER TOP -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">

            <div>
                <p class="text-xs text-gray-400">
                    Kode Pesanan
                </p>

                <p class="font-bold text-[#111727] mt-1">
                    {{ $order->order_code }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">

                <span class="text-xs text-gray-400">
                    {{ $order->created_at }}
                </span>

                @if ($order->status == 'ongoing')
                    <span class="px-3 py-1.5 rounded-full text-xs font-semibold bg-green-50 text-green-700">
                        Berlangsung
                    </span>
                @elseif ($order->status == 'draft')
                    <span class="px-3 py-1.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">
                        Menunggu Konfirmasi
                    </span>
                @elseif ($order->status == 'confirmed')
                    <span class="px-3 py-1.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">
                        Siap Diambil
                    </span>
                @endif

            </div>

        </div>

        <!-- PRODUCT INFORMATION -->
        @foreach ($products as $product)

            <div class="flex flex-col lg:flex-row lg:items-center gap-5 mb-5">

                <!-- PRODUCT -->
                <div class="flex items-center gap-4 flex-1">

                    <div class="w-24 h-24 shrink-0 bg-gray-100 rounded-xl overflow-hidden">
                        <img src="{{ $product->image }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover">
                    </div>

                    <div>
                        <span class="text-xs text-[#3049D8] font-semibold">
                            {{ $product->category }}
                        </span>

                        <h3 class="font-bold text-[#111727] mt-1">
                            {{ $product->brand }}
                            {{ $product->model }}
                            {{ $product->name }}
                        </h3>

                        <p class="text-xs text-gray-500 mt-2">
                            {{ $product->quantity }} Unit
                        </p>
                    </div>

                </div>

            </div>

        @endforeach

        <!-- RENTAL DATE -->
        <div class="grid grid-cols-2 gap-5 lg:w-64">

            <div>
                <p class="text-xs text-gray-400">
                    Tanggal Mulai
                </p>

                <p class="text-sm font-semibold text-gray-700 mt-2">
                    {{ $order->start_date }}
                </p>
            </div>

            <div>
                <p class="text-xs text-gray-400">
                    Tanggal Selesai
                </p>

                <p class="text-sm font-semibold text-gray-700 mt-2">
                    {{ $order->end_date }}
                </p>
            </div>

        </div>

        <!-- ACTION -->
        <div class="lg:w-32 mt-5">
            <div class="flex items-center gap-3">
            <a href="#"
                class="flex items-center justify-center gap-2 w-full border border-[#3049D8] text-[#3049D8] hover:bg-[#3049D8] hover:text-white rounded-lg px-4 py-2.5 text-sm font-semibold transition">

                Detail

                <svg class="w-4 h-4" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path d="m9 18 6-6-6-6" stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"/>
                </svg>

            </a>
            <form action="{{ route('order.cancel', $order->id) }}"
          method="POST"
          >

        @csrf

        <button type="submit"
            class="flex items-center justify-center gap-2 w-full border bg-[#d83030] text-white hover:bg-white hover:text-[#d83030] hover:border-[#d83030] rounded-lg px-4 py-2.5 text-sm font-semibold transition">

            Batalkan

        </button>

    </form>

        </div>

    </div>

@empty

    <div class="p-10 text-center text-gray-500">
        Belum ada pesanan.
    </div>

@endforelse


            </div>


            <!-- LIST FOOTER -->
            <div class="p-5 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-3">

                <p class="text-xs text-gray-500">
                    Menampilkan
                </p>

                <span class="text-xs text-gray-400">
                    U-Sewa
                </span>

            </div>

        </div>

    </div>

</div>



@include('components.footer')


</body>
</html>
