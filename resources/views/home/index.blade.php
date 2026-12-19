
<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog - U-Sewa</title>
    <x-favicon />

    <script src="https://cdn.tailwindcss.com"></script>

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

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .product-card {
            transition: all 0.25s ease;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>

@include('components.nav')

<body class="bg-soft text-gray-800">




    <!-- HERO SECTION -->
    <section class="bg-navy text-white relative overflow-hidden">

        <div class="absolute -right-20 -top-32 w-96 h-96 bg-primary opacity-20 rounded-full blur-3xl"></div>
        <div class="absolute -left-20 bottom-0 w-72 h-72 bg-blue-500 opacity-10 rounded-full blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-5 lg:px-8 py-20 lg:py-24 relative">

            <div class="max-w-2xl">
                <h1 class="text-4xl lg:text-5xl font-extrabold leading-tight mt-7">
                    YO<span class="text-blue-400">U-</span>Butuh barang? <br>
                    <span class="text-blue-400">U</span>-Sewa aja!
                </h1> <br>



                <!-- SEARCH -->
                <form action="{{ route('home.index') }}" method="GET"
                    class="mt-9 bg-white rounded-xl p-2 flex items-center shadow-xl max-w-xl">

                    <input type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari laptop, kamera, dan lainnya..."
                        class="w-full px-4 py-3 text-gray-800 outline-none text-sm">

                    <button type="submit"
                            class="bg-primary hover:bg-secondary text-white px-6 py-3 rounded-lg font-semibold text-sm">
                        Cari
                    </button>
                </form>


            </div>
        </div>
    </section>


    <!-- MAIN CONTENT -->
    <main id="katalog" class="max-w-7xl mx-auto px-5 lg:px-8 py-16">

        <!-- SECTION TITLE -->
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">

            <div>
                <p class="text-primary font-semibold text-sm">PILIH SESUAI KEBUTUHANMU</p>
                <h2 class="text-3xl font-bold text-navy mt-2">
                    Katalog Barang
                </h2>
                <p class="text-gray-500 text-sm mt-2">
                    Temukan barang yang ingin kamu sewa.
                </p>
            </div>

            <span class="text-sm text-gray-500">
                Menampilkan {{ $katalog->count() }} produk
            </span>

        </div>

        <!-- PRODUCT GRID -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">

            @foreach ($katalog as $product)

                <div class="product-card bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-xl">

                    <!-- PRODUCT IMAGE -->
                    <div class="relative bg-gray-100 h-56 overflow-hidden">

                        <img src="{{ $product['image'] }}"
                             alt="{{ $product['name'] }}"
                             class="w-full h-full object-cover hover:scale-105 transition duration-500">

                        <span class="absolute top-4 left-4 bg-white text-primary text-xs font-semibold px-3 py-1.5 rounded-full shadow-sm">
                            {{ $product['category'] }}
                        </span>

                    </div>


                    <!-- PRODUCT DETAIL -->
                    <div class="p-5">

                        <div class="flex justify-between items-start gap-3">

                            <div>
                                <h3 class="font-bold text-lg text-navy">
                                    {{ $product['name'] }}
                                </h3>

                                <p class="text-gray-500 text-sm mt-2 leading-relaxed">
                                    {{ $product['description'] }}
                                </p>
                            </div>

                        </div>

                        <div class="flex items-center justify-between mt-5 pt-4 border-t border-gray-100">

                            <div>
                                <p class="text-xs text-gray-400">Harga sewa mulai</p>

                                <p class="text-primary text-xl font-bold mt-1">
                                    Rp{{ $product['price'] }}
                                    <span class="text-xs text-gray-400 font-normal">
                                        / 24 jam
                                    </span>
                                </p>
                            </div>

                            <div class="text-right">
                                <span class="text-xs text-gray-400">Stok tersedia</span>
                                <p class="text-sm font-semibold text-green-600 mt-1">
                                    {{ $product['stock'] }} Unit
                                </p>
                            </div>

                        </div>

                        <a href="/det/{{ $product['id'] }}"
                           class="block text-center bg-primary hover:bg-secondary text-white font-semibold text-sm py-3 rounded-lg mt-5 transition">
                            Sewa Sekarang
                        </a>

                    </div>

                </div>

            @endforeach

        </div>



    </main>

@include('components.footer')

</body>

</html>
