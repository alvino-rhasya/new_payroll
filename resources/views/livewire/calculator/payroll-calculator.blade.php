<div class="max-w-2xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    <!-- Flash sukses -->
    @if(session()->has('success'))
        <div class="mb-6 bg-teal-50 border border-teal-200 text-teal-800 px-4 py-3 rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5 text-teal-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="font-medium text-sm">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-slate-200/80 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-violet-500 via-amber-400 to-teal-400"></div>

        <div class="mb-6">
            <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-3">
                <div class="p-2 bg-violet-100 rounded-xl">
                    <svg class="w-5 h-5 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                </div>
                Kalkulator Penggajian
            </h2>
            <p class="text-sm text-slate-500 mt-1">Hitung dan terbitkan slip gaji karyawan.</p>
        </div>

        <form wire:submit="savePayroll" class="space-y-5">

            <!-- Pilih Karyawan -->
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Karyawan</label>
                <select wire:model="employee_id" class="block w-full rounded-xl border-slate-300 shadow-sm focus:ring-2 focus:ring-violet-500 focus:border-violet-500 sm:text-sm transition-all">
                    <option value="">-- Pilih Karyawan --</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}">{{ $emp->nik }} — {{ $emp->name }}</option>
                    @endforeach
                </select>
                @error('employee_id') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <!-- Periode Gaji -->
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">Periode Gaji</label>
                <input type="text" wire:model="month_year" class="block w-full rounded-xl border-slate-300 shadow-sm focus:ring-2 focus:ring-violet-500 focus:border-violet-500 sm:text-sm transition-all" placeholder="Mei 2026">
                @error('month_year') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <!-- Input Nominal -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">Gaji Pokok</label>
                    <input type="number" wire:model.live="basic_salary" min="0" class="block w-full rounded-xl border-slate-300 shadow-sm focus:ring-2 focus:ring-violet-500 focus:border-violet-500 sm:text-sm transition-all" placeholder="0">
                    @error('basic_salary') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-teal-600 mb-1">+ Tunjangan</label>
                    <input type="number" wire:model.live="allowance" min="0" class="block w-full rounded-xl border-slate-300 shadow-sm focus:ring-2 focus:ring-teal-500 focus:border-teal-500 sm:text-sm transition-all" placeholder="0">
                </div>
                <div>
                    <label class="block text-sm font-medium text-red-500 mb-1">- Potongan</label>
                    <input type="number" wire:model.live="deduction" min="0" class="block w-full rounded-xl border-slate-300 shadow-sm focus:ring-2 focus:ring-red-400 focus:border-red-400 sm:text-sm transition-all" placeholder="0">
                </div>
            </div>

            <!-- Take Home Pay -->
            <div class="bg-gradient-to-r from-slate-900 to-slate-800 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-slate-400">Take Home Pay (THP)</p>
                    <p class="text-xs text-slate-500">Gaji Pokok + Tunjangan - Potongan</p>
                </div>
                <div class="text-3xl sm:text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-amber-300">
                    Rp {{ number_format($net_salary, 0, ',', '.') }}
                </div>
            </div>

            <button type="submit"
                wire:loading.attr="disabled"
                class="w-full bg-gradient-to-r from-violet-600 to-violet-700 hover:from-violet-700 hover:to-violet-800 text-white font-semibold py-3 px-4 rounded-xl shadow-md shadow-violet-600/20 hover:shadow-lg hover:shadow-violet-600/30 transition-all disabled:opacity-50 flex items-center justify-center gap-2">
                <span wire:loading.remove class="flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                    Simpan Slip Gaji
                </span>
                <span wire:loading class="flex items-center gap-2">
                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    Menyimpan...
                </span>
            </button>

        </form>
    </div>
</div>