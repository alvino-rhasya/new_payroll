<div class="max-w-6xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    <!-- Flash Message -->
    @if(session()->has('success'))
        <div class="mb-6 bg-teal-50 border border-teal-200 text-teal-800 px-4 py-3 rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5 text-teal-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="font-medium text-sm">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-3">
                <div class="p-2 bg-amber-100 rounded-xl">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                Riwayat Slip Gaji
            </h2>
            <p class="text-sm text-slate-500 mt-1">Lihat dan cetak slip gaji yang sudah diterbitkan.</p>
        </div>

        <!-- Dropdown filter periode -->
        <div class="relative">
            <select wire:model.live="filterPeriod" class="rounded-xl border-slate-300 shadow-sm focus:ring-2 focus:ring-violet-500 focus:border-violet-500 text-sm pl-4 pr-10 py-2.5 appearance-none bg-white transition-all">
                <option value="">Semua Periode</option>
                @foreach($periods as $period)
                    <option value="{{ $period }}">{{ $period }}</option>
                @endforeach
            </select>
            <svg class="w-4 h-4 text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Karyawan</th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Periode</th>
                        <th scope="col" class="px-6 py-3.5 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Gaji Pokok</th>
                        <th scope="col" class="px-6 py-3.5 text-right text-xs font-semibold text-teal-600 uppercase tracking-wider">+ Tunjangan</th>
                        <th scope="col" class="px-6 py-3.5 text-right text-xs font-semibold text-red-500 uppercase tracking-wider">- Potongan</th>
                        <th scope="col" class="px-6 py-3.5 text-right text-xs font-semibold text-slate-700 uppercase tracking-wider">Take Home Pay</th>
                        <th scope="col" class="px-6 py-3.5 text-center text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">

                    @forelse($payrolls as $p)
                        <tr class="hover:bg-violet-50/30 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-gradient-to-br from-violet-100 to-violet-200 text-violet-600 rounded-full flex items-center justify-center font-bold text-sm">
                                        {{ substr($p->employee->name, 0, 1) }}
                                    </div>
                                    <span class="font-semibold text-slate-800">{{ $p->employee->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-xs font-medium bg-slate-100 text-slate-600 px-2 py-1 rounded-lg">{{ $p->month_year }}</span>
                            </td>
                            <td class="px-6 py-4 text-right font-medium text-slate-700">Rp {{ number_format($p->basic_salary, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-right font-medium text-teal-600">+{{ number_format($p->allowance, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-right font-medium text-red-500">-{{ number_format($p->deduction, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-right">
                                <span class="font-extrabold text-slate-900">Rp {{ number_format($p->net_salary, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if(Route::has('payroll.cetak'))
                                    <a href="{{ route('payroll.cetak', $p->id) }}" target="_blank"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-violet-50 text-violet-700 hover:bg-violet-100 text-xs font-semibold rounded-lg transition-all">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                        Cetak
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-slate-400">
                                    <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mb-4">
                                        <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    </div>
                                    <p class="text-sm font-medium text-slate-500">Belum ada riwayat slip gaji.</p>
                                    <a href="{{ route('payroll.calculator') }}" wire:navigate class="text-xs text-violet-600 hover:text-violet-800 font-medium mt-2 transition-colors">Buat slip gaji baru →</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $payrolls->links() }}
    </div>

</div>