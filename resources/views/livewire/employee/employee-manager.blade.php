<!-- Bungkus komponen dalam satu root element -->
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Manajemen Karyawan</h1>
        <p class="mt-1 text-sm text-slate-500">Kelola data karyawan, tambah anggota baru, atau perbarui informasi.</p>
    </div>

    <!-- ✅ Flash Message Notifikasi Sukses -->
    @if (session()->has('success'))
        <div class="mb-6 bg-teal-50 border border-teal-200 text-teal-800 px-4 py-3 rounded-xl flex items-center gap-3 animate-pulse-once">
            <svg class="w-5 h-5 text-teal-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="font-medium text-sm">{{ session('success') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- KOLOM KIRI: Form Tambah Karyawan -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200/80 lg:col-span-1 h-fit relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-violet-500 via-violet-400 to-amber-400"></div>
            
            <h3 class="text-lg font-bold text-slate-800 mb-6 flex items-center gap-2">
                @if($isEditMode)
                    <div class="p-1.5 bg-amber-100 rounded-lg">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </div>
                    <span>Edit Karyawan</span>
                @else
                    <div class="p-1.5 bg-violet-100 rounded-lg">
                        <svg class="w-4 h-4 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                    </div>
                    <span>Karyawan Baru</span>
                @endif
            </h3>

            <form wire:submit="store" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">Nama Lengkap</label>
                    <input type="text" wire:model.blur="name" class="block w-full rounded-xl border-slate-300 shadow-sm focus:ring-2 focus:ring-violet-500 focus:border-violet-500 sm:text-sm transition-all" placeholder="Masukkan nama">
                    @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">Nomor Induk / NIK</label>
                    <input type="text" wire:model.blur="nik" class="block w-full rounded-xl border-slate-300 shadow-sm focus:ring-2 focus:ring-violet-500 focus:border-violet-500 sm:text-sm transition-all" placeholder="Ketik NIK">
                    @error('nik') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">No. Telepon</label>
                    <input type="text" wire:model.blur="phone" class="block w-full rounded-xl border-slate-300 shadow-sm focus:ring-2 focus:ring-violet-500 focus:border-violet-500 sm:text-sm transition-all" placeholder="08123456789">
                    @error('phone') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">Jabatan</label>
                    <select wire:model="position" class="block w-full rounded-xl border-slate-300 shadow-sm focus:ring-2 focus:ring-violet-500 focus:border-violet-500 sm:text-sm transition-all">
                        <option value="">-- Pilih Jabatan --</option>
                        <option value="Staff IT">Staff IT</option>
                        <option value="HRD / Personalia">HRD / Personalia</option>
                        <option value="Keuangan">Keuangan</option>
                        <option value="Marketing">Marketing</option>
                    </select>
                    @error('position') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1">Alamat</label>
                    <textarea wire:model.blur="address" class="block w-full rounded-xl border-slate-300 shadow-sm focus:ring-2 focus:ring-violet-500 focus:border-violet-500 sm:text-sm transition-all" rows="3" placeholder="Masukkan alamat lengkap"></textarea>
                    @error('address') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="pt-2 flex gap-3">
                    <button type="submit"
                        wire:loading.attr="disabled"
                        class="flex-1 bg-gradient-to-r from-violet-600 to-violet-700 hover:from-violet-700 hover:to-violet-800 text-white font-medium py-2.5 px-4 rounded-xl shadow-md shadow-violet-600/20 hover:shadow-lg hover:shadow-violet-600/30 transition-all disabled:opacity-50 flex justify-center items-center">
                        <span wire:loading.remove>{{ $isEditMode ? 'Simpan Perubahan' : 'Tambahkan' }}</span>
                        <span wire:loading class="flex items-center gap-2">
                            <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            Menyimpan...
                        </span>
                    </button>
                    
                    @if($isEditMode)
                        <button type="button" wire:click="resetForm" class="px-4 py-2.5 bg-white border border-slate-300 text-slate-600 hover:bg-slate-50 font-medium rounded-xl shadow-sm transition-all">Batal</button>
                    @endif
                </div>
            </form>
        </div>

        <!-- KOLOM KANAN: Tabel Karyawan -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 lg:col-span-2 overflow-hidden flex flex-col">
            <!-- Header + Search -->
            <div class="p-5 border-b border-slate-100 bg-slate-50/50">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <h3 class="text-lg font-bold text-slate-800">Daftar Karyawan</h3>
                        <span class="bg-violet-100 text-violet-700 text-xs font-semibold px-2.5 py-0.5 rounded-full">{{ count($employees) }} data</span>
                    </div>
                    <!-- Search Bar -->
                    <div class="relative">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama, NIK, jabatan..." class="pl-9 pr-4 py-2 w-full sm:w-64 rounded-xl border-slate-300 shadow-sm focus:ring-2 focus:ring-violet-500 focus:border-violet-500 text-sm transition-all">
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto flex-1">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Karyawan</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Jabatan</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Kontak & Alamat</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        
                        @forelse($employees as $item)
                            <tr class="hover:bg-violet-50/30 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-violet-100 to-violet-200 text-violet-600 rounded-full flex items-center justify-center font-bold text-base">
                                            {{ substr($item->name, 0, 1) }}
                                        </div>
                                        <div class="ml-3.5">
                                            <div class="text-sm font-semibold text-slate-900">{{ $item->name }}</div>
                                            <div class="text-xs text-slate-400 font-mono">{{ $item->nik }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold 
                                        {{ $item->position == 'Staff IT' ? 'bg-blue-50 text-blue-700 ring-1 ring-blue-600/10' : 
                                          ($item->position == 'HRD / Personalia' ? 'bg-purple-50 text-purple-700 ring-1 ring-purple-600/10' : 
                                          ($item->position == 'Keuangan' ? 'bg-teal-50 text-teal-700 ring-1 ring-teal-600/10' : 
                                          ($item->position == 'Marketing' ? 'bg-amber-50 text-amber-700 ring-1 ring-amber-600/10' : 'bg-slate-100 text-slate-700 ring-1 ring-slate-600/10'))) }}">
                                        {{ $item->position }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-slate-700 truncate max-w-[200px]" title="{{ $item->address }}">{{ $item->address }}</div>
                                    <div class="text-xs text-slate-400 mt-0.5 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                        {{ $item->phone }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button wire:click="edit({{ $item->id }})" class="text-violet-600 hover:text-violet-800 bg-violet-50 hover:bg-violet-100 p-2 rounded-lg transition-all" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                        </button>
                                        <button wire:click="delete({{ $item->id }})" wire:confirm="Yakin ingin menghapus karyawan ini?" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition-all" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center text-slate-400">
                                        <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mb-4">
                                            <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                        </div>
                                        @if($search)
                                            <p class="text-sm font-medium text-slate-500">Tidak ditemukan hasil untuk "{{ $search }}"</p>
                                            <p class="text-xs mt-1">Coba kata kunci lain.</p>
                                        @else
                                            <p class="text-sm font-medium text-slate-500">Belum ada data karyawan.</p>
                                            <p class="text-xs mt-1">Gunakan form di sebelah kiri untuk menambahkan.</p>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>