<footer id="kontak" class="bg-navy text-white">

        <div class="max-w-7xl mx-auto px-5 lg:px-8 pt-14 pb-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 pb-12">

                <!-- BRAND -->
                <div>
                    <a href="#" class="flex items-center gap-2">
                            <span class="grid h-12 w-32 place-content-center">

                            <img src="{{ asset('images/LogoHeader.png') }}" alt="Logo">

                            </span>
                    </a>

                    <p class="text-gray-400 text-sm leading-relaxed mt-5 max-w-xs">
                        U-Sewa adalah platform persewaan barang
                        yang memudahkan kamu mendapatkan
                        kebutuhan tanpa harus membeli.
                    </p>
                </div>


                <!-- NAVIGATION -->
                <div>
                    <h3 class="font-bold text-lg mb-5">Navigasi</h3>

                    <ul class="space-y-3 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="#katalog" class="hover:text-white transition">Katalog Barang</a></li>
                        <li><a href="#tentang" class="hover:text-white transition">Tentang Kami</a></li>
                        <li><a href="{{ url('/login') }}" class="hover:text-white transition">Masuk</a></li>
                    </ul>
                </div>


                <!-- CONTACT -->
                <div>
                    <h3 class="font-bold text-lg mb-5">Hubungi Kami</h3>

                    <ul class="space-y-4 text-sm text-gray-400">
                        <li class="flex items-center gap-3">
                            <span class="text-blue-400">✉</span>
                            info@u-sewa.com
                        </li>

                        <li class="flex items-center gap-3">
                            <span class="text-blue-400">☎</span>
                            +62 812-3456-7890
                        </li>

                        <li class="flex items-center gap-3">
                            <span class="text-blue-400">⌖</span>
                            Indonesia
                        </li>
                    </ul>
                </div>

            </div>


            <!-- COPYRIGHT -->
            <div class="border-t border-gray-700 pt-7 flex flex-col sm:flex-row justify-between items-center gap-3">

                <p class="text-gray-500 text-xs">
                    © {{ date('Y') }} U-Sewa. All rights reserved.
                </p>

                <p class="text-gray-500 text-xs">
                    Sewa lebih mudah, kebutuhan terpenuhi.
                </p>

            </div>

        </div>
    </footer>
