<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    <!-- Greeting -->
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $greeting }}, {{ $userName }}! 👋</h1>
        <p class="mt-1 text-sm text-slate-500">Berikut ringkasan data payroll Anda untuk periode <span class="font-semibold text-violet-600">{{ $periodeBulanIni }}</span>.</p>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

        <!-- Card: Total Karyawan -->
        <div class="relative bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden group hover:shadow-lg hover:border-violet-300 transition-all duration-300">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-violet-100 rounded-full opacity-40 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-3">
                    <div class="p-2.5 bg-violet-100 text-violet-600 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Karyawan</span>
                </div>
                <p class="text-3xl font-extrabold text-slate-900">{{ $totalKaryawan }}</p>
                <p class="text-xs text-slate-400 mt-1">Total terdaftar</p>
            </div>
        </div>

        <!-- Card: Gaji Cair -->
        <div class="relative bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden group hover:shadow-lg hover:border-teal-300 transition-all duration-300">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-teal-100 rounded-full opacity-40 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-3">
                    <div class="p-2.5 bg-teal-100 text-teal-600 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Gaji Cair</span>
                </div>
                <p class="text-2xl font-extrabold text-slate-900">Rp {{ number_format($totalGaji, 0, ',', '.') }}</p>
                <p class="text-xs text-slate-400 mt-1">Bulan ini</p>
            </div>
        </div>

        <!-- Card: Slip Terbit -->
        <div class="relative bg-white p-5 rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden group hover:shadow-lg hover:border-amber-300 transition-all duration-300">
            <div class="absolute -right-4 -top-4 w-20 h-20 bg-amber-100 rounded-full opacity-40 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-3">
                    <div class="p-2.5 bg-amber-100 text-amber-600 rounded-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Slip Gaji</span>
                </div>
                <p class="text-3xl font-extrabold text-slate-900">{{ $slipBulanIni }}</p>
                <p class="text-xs text-slate-400 mt-1">Terbit bulan ini</p>
            </div>
        </div>

        <!-- Card: Akses Cepat -->
        <div class="relative bg-gradient-to-br from-violet-600 via-violet-700 to-slate-900 p-5 rounded-2xl shadow-lg shadow-violet-600/15 overflow-hidden">
            <div class="absolute top-0 right-0 -mr-6 -mt-6 w-28 h-28 rounded-full bg-white opacity-[0.07]"></div>
            <div class="absolute bottom-0 left-0 -ml-4 -mb-4 w-20 h-20 rounded-full bg-amber-400 opacity-[0.12]"></div>
            <h3 class="text-violet-200 font-semibold text-xs uppercase tracking-wider mb-3 relative z-10">Akses Cepat</h3>
            <div class="flex flex-col gap-2 relative z-10">
                <a href="{{ route('employee.index') }}" wire:navigate class="flex items-center justify-between p-2.5 rounded-xl bg-white/10 text-white hover:bg-white/20 transition-all backdrop-blur-sm text-sm">
                    <span class="font-medium">Kelola Karyawan</span>
                    <svg class="w-4 h-4 text-violet-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
                <a href="{{ route('payroll.calculator') }}" wire:navigate class="flex items-center justify-between p-2.5 rounded-xl bg-white/10 text-white hover:bg-white/20 transition-all backdrop-blur-sm text-sm">
                    <span class="font-medium">Buat Slip Gaji</span>
                    <svg class="w-4 h-4 text-violet-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>

    </div>

    <!-- Two Column Widgets -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Widget: Karyawan Terbaru -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-slate-800 flex items-center gap-2">
                    <svg class="w-4 h-4 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                    Karyawan Terbaru
                </h3>
                <a href="{{ route('employee.index') }}" wire:navigate class="text-xs font-medium text-violet-600 hover:text-violet-800 transition-colors">Lihat Semua →</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentEmployees as $emp)
                    <div class="px-6 py-3 flex items-center justify-between hover:bg-slate-50/50 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-gradient-to-br from-violet-100 to-violet-200 text-violet-600 rounded-full flex items-center justify-center font-bold text-sm">
                                {{ substr($emp->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-800">{{ $emp->name }}</p>
                                <p class="text-xs text-slate-400">NIK: {{ $emp->nik }}</p>
                            </div>
                        </div>
                        <span class="text-xs font-medium px-2 py-0.5 rounded-full
                            {{ $emp->position == 'Staff IT' ? 'bg-blue-50 text-blue-600' :
                               ($emp->position == 'HRD / Personalia' ? 'bg-purple-50 text-purple-600' :
                               ($emp->position == 'Keuangan' ? 'bg-teal-50 text-teal-600' :
                               ($emp->position == 'Marketing' ? 'bg-amber-50 text-amber-600' : 'bg-slate-100 text-slate-600'))) }}">
                            {{ $emp->position }}
                        </span>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-slate-400">Belum ada karyawan terdaftar.</div>
                @endforelse
            </div>
        </div>

        <!-- Widget: Slip Gaji Terakhir -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-slate-800 flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Slip Gaji Terakhir
                </h3>
                <a href="{{ route('payroll.history') }}" wire:navigate class="text-xs font-medium text-violet-600 hover:text-violet-800 transition-colors">Lihat Semua →</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentPayrolls as $p)
                    <div class="px-6 py-3 flex items-center justify-between hover:bg-slate-50/50 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-gradient-to-br from-amber-100 to-amber-200 text-amber-600 rounded-full flex items-center justify-center font-bold text-sm">
                                {{ substr($p->employee->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-slate-800">{{ $p->employee->name }}</p>
                                <p class="text-xs text-slate-400">{{ $p->month_year }}</p>
                            </div>
                        </div>
                        <span class="text-sm font-bold text-teal-600">Rp {{ number_format($p->net_salary, 0, ',', '.') }}</span>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-slate-400">Belum ada slip gaji.</div>
                @endforelse
            </div>
        </div>

    </div>
</div>