<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<nav x-data="{ open: false }" class="bg-slate-900 sticky top-0 z-50 shadow-lg shadow-slate-900/10">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-2.5">
                        <div class="w-8 h-8 bg-gradient-to-br from-violet-500 to-amber-400 rounded-lg flex items-center justify-center shadow-md shadow-violet-500/20">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="text-white font-bold text-lg tracking-tight hidden sm:inline">Payroll<span class="text-amber-400">Pro</span></span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden sm:flex sm:items-center sm:ms-8 gap-1">
                    <a href="{{ route('dashboard') }}" wire:navigate
                       class="px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200 flex items-center gap-2
                              {{ request()->routeIs('dashboard') ? 'bg-violet-600/80 text-white shadow-md shadow-violet-600/20' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        Dashboard
                    </a>
                    <a href="{{ route('employee.index') }}" wire:navigate
                       class="px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200 flex items-center gap-2
                              {{ request()->routeIs('employee.index') ? 'bg-violet-600/80 text-white shadow-md shadow-violet-600/20' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Karyawan
                    </a>
                    <a href="{{ route('payroll.calculator') }}" wire:navigate
                       class="px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200 flex items-center gap-2
                              {{ request()->routeIs('payroll.calculator') ? 'bg-violet-600/80 text-white shadow-md shadow-violet-600/20' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        Kalkulator
                    </a>
                    <a href="{{ route('payroll.history') }}" wire:navigate
                       class="px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200 flex items-center gap-2
                              {{ request()->routeIs('payroll.history') ? 'bg-violet-600/80 text-white shadow-md shadow-violet-600/20' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Riwayat Gaji
                    </a>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-sm font-medium text-slate-300 hover:text-white hover:bg-white/10 transition-all duration-200 focus:outline-none">
                            <div class="w-8 h-8 bg-gradient-to-br from-violet-500 to-violet-700 rounded-full flex items-center justify-center text-white text-xs font-bold shadow-md shadow-violet-500/20">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <span x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></span>
                            <svg class="fill-current h-4 w-4 text-slate-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile')" wire:navigate>
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <button wire:click="logout" class="w-full text-start">
                            <x-dropdown-link>
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </button>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 focus:outline-none transition duration-200">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-slate-800 border-t border-slate-700">
        <div class="pt-2 pb-3 space-y-1 px-3">
            <a href="{{ route('dashboard') }}" wire:navigate class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-violet-600 text-white' : 'text-slate-300 hover:bg-white/10' }}">Dashboard</a>
            <a href="{{ route('employee.index') }}" wire:navigate class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('employee.index') ? 'bg-violet-600 text-white' : 'text-slate-300 hover:bg-white/10' }}">Karyawan</a>
            <a href="{{ route('payroll.calculator') }}" wire:navigate class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('payroll.calculator') ? 'bg-violet-600 text-white' : 'text-slate-300 hover:bg-white/10' }}">Kalkulator</a>
            <a href="{{ route('payroll.history') }}" wire:navigate class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('payroll.history') ? 'bg-violet-600 text-white' : 'text-slate-300 hover:bg-white/10' }}">Riwayat Gaji</a>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-3 border-t border-slate-700 px-3">
            <div class="flex items-center gap-3 px-3 mb-3">
                <div class="w-10 h-10 bg-gradient-to-br from-violet-500 to-violet-700 rounded-full flex items-center justify-center text-white font-bold">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </div>
                <div>
                    <div class="text-sm font-medium text-white" x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>
                    <div class="text-xs text-slate-400">{{ auth()->user()->email }}</div>
                </div>
            </div>

            <div class="space-y-1">
                <a href="{{ route('profile') }}" wire:navigate class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-300 hover:bg-white/10">Profile</a>
                <button wire:click="logout" class="w-full text-start block px-3 py-2 rounded-lg text-sm font-medium text-slate-300 hover:bg-white/10">Log Out</button>
            </div>
        </div>
    </div>
</nav>