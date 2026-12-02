<x-app-layout>
    <x-slot name="header">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-[0.18em] text-[#7C8BC5]">
                <span class="h-2 w-2 rounded-full bg-[#526FE5]"></span>
                Sentria · Finance
            </div>
            <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-[#26345C]">
                Financial Reports
            </h2>
            <p class="mt-1 text-sm text-[#8791AD]">
                Pilih laporan untuk melihat kondisi keuanganmu.
            </p>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Welcome Banner --}}
            <section class="relative isolate overflow-hidden rounded-[28px] bg-gradient-to-br from-[#526FE5] via-[#6674E8] to-[#8565DB] p-6 text-white shadow-[0_14px_30px_rgba(82,111,229,0.20)] sm:p-8">
                <div class="pointer-events-none absolute -right-10 -top-16 h-52 w-52 rounded-full border-[25px] border-white/10"></div>

                <div class="relative max-w-xl">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl border border-white/20 bg-white/15 text-xl">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>

                    <h3 class="text-xl font-extrabold sm:text-2xl">
                        Your Financial Overview
                    </h3>

                    <p class="mt-2 text-sm leading-relaxed text-white/80">
                        Pantau pemasukan, pengeluaran, dan arus kas melalui laporan keuangan yang tersusun lebih rapi.
                    </p>
                </div>
            </section>

            {{-- Report Cards --}}
            <section>
                <div class="mb-4">
                    <h3 class="font-extrabold text-[#26345C]">Pilih Jenis Laporan</h3>
                    <p class="mt-1 text-sm text-[#929BB7]">
                        Tersedia tiga jenis laporan keuangan.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">

                    {{-- Expense Report --}}
                    <a href="{{ route('reports.expenses') }}"
                       class="group rounded-[26px] bg-white p-5 shadow-[7px_7px_18px_#dce2f2,-7px_-7px_18px_#ffffff] transition duration-200 hover:-translate-y-1 hover:shadow-[9px_12px_24px_#dce2f2,-7px_-7px_18px_#ffffff] sm:p-6">

                        <div class="flex items-start justify-between">
                            <div class="flex h-14 w-14 items-center justify-center rounded-[20px] bg-[#FCE5EC] text-xl text-[#D65B7A]">
                                <i class="fa-solid fa-arrow-trend-down"></i>
                            </div>

                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#F8F9FF] text-[#A0A9C0] transition group-hover:bg-[#FCE5EC] group-hover:text-[#D65B7A]">
                                <i class="fa-solid fa-arrow-up-right-from-square text-sm"></i>
                            </div>
                        </div>

                        <h4 class="mt-5 text-lg font-extrabold text-[#26345C]">
                            Expense Report
                        </h4>

                        <p class="mt-2 min-h-[48px] text-sm leading-relaxed text-[#929BB7]">
                            Pantau pengeluaran berdasarkan periode, kategori, dan akun.
                        </p>

                        <div class="mt-5 flex items-center gap-2 text-sm font-bold text-[#D65B7A]">
                            Lihat laporan
                            <i class="fa-solid fa-arrow-right text-xs transition group-hover:translate-x-1"></i>
                        </div>
                    </a>

                    {{-- Income Report --}}
                    <a href="{{ route('reports.income') }}"
                       class="group rounded-[26px] bg-white p-5 shadow-[7px_7px_18px_#dce2f2,-7px_-7px_18px_#ffffff] transition duration-200 hover:-translate-y-1 hover:shadow-[9px_12px_24px_#dce2f2,-7px_-7px_18px_#ffffff] sm:p-6">

                        <div class="flex items-start justify-between">
                            <div class="flex h-14 w-14 items-center justify-center rounded-[20px] bg-[#DFF5ED] text-xl text-[#21966B]">
                                <i class="fa-solid fa-arrow-trend-up"></i>
                            </div>

                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#F8F9FF] text-[#A0A9C0] transition group-hover:bg-[#DFF5ED] group-hover:text-[#21966B]">
                                <i class="fa-solid fa-arrow-up-right-from-square text-sm"></i>
                            </div>
                        </div>

                        <h4 class="mt-5 text-lg font-extrabold text-[#26345C]">
                            Income Report
                        </h4>

                        <p class="mt-2 min-h-[48px] text-sm leading-relaxed text-[#929BB7]">
                            Lihat total pemasukan, sumber pendapatan, dan perkembangannya.
                        </p>

                        <div class="mt-5 flex items-center gap-2 text-sm font-bold text-[#21966B]">
                            Lihat laporan
                            <i class="fa-solid fa-arrow-right text-xs transition group-hover:translate-x-1"></i>
                        </div>
                    </a>

                    {{-- Cash Flow Report --}}
                    <a href="{{ route('reports.cash-flow') }}"
                       class="group rounded-[26px] bg-white p-5 shadow-[7px_7px_18px_#dce2f2,-7px_-7px_18px_#ffffff] transition duration-200 hover:-translate-y-1 hover:shadow-[9px_12px_24px_#dce2f2,-7px_-7px_18px_#ffffff] sm:p-6">

                        <div class="flex items-start justify-between">
                            <div class="flex h-14 w-14 items-center justify-center rounded-[20px] bg-[#F0EFFF] text-xl text-[#526FE5]">
                                <i class="fa-solid fa-scale-balanced"></i>
                            </div>

                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#F8F9FF] text-[#A0A9C0] transition group-hover:bg-[#F0EFFF] group-hover:text-[#526FE5]">
                                <i class="fa-solid fa-arrow-up-right-from-square text-sm"></i>
                            </div>
                        </div>

                        <h4 class="mt-5 text-lg font-extrabold text-[#26345C]">
                            Cash Flow Report
                        </h4>

                        <p class="mt-2 min-h-[48px] text-sm leading-relaxed text-[#929BB7]">
                            Bandingkan pemasukan dan pengeluaran untuk mengetahui arus kas bersih.
                        </p>

                        <div class="mt-5 flex items-center gap-2 text-sm font-bold text-[#526FE5]">
                            Lihat laporan
                            <i class="fa-solid fa-arrow-right text-xs transition group-hover:translate-x-1"></i>
                        </div>
                    </a>

                </div>
            </section>

            {{-- Information --}}
            <section class="flex items-start gap-3 rounded-[22px] border border-[#E4E8FA] bg-[#F8F9FF] p-4 sm:p-5">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#EEF0FF] text-[#526FE5]">
                    <i class="fa-solid fa-circle-info"></i>
                </div>

                <div>
                    <h4 class="text-sm font-bold text-[#344266]">
                        Tentang Laporan Sentria
                    </h4>
                    <p class="mt-1 text-xs leading-relaxed text-[#929BB7]">
                        Semua laporan dibuat berdasarkan transaksi yang sudah kamu catat. Kamu bisa mengatur periode laporan dan mengunduh hasilnya dalam format Excel atau PDF.
                    </p>
                </div>
            </section>

        </div>
    </div>
</x-app-layout>
