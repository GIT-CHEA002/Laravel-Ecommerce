{{-- resources/views/components/login-required-modal.blade.php --}}
<div x-data="{ open: false }" x-on:login-required.window="open = true" x-on:keydown.escape.window="open = false">

    <div x-show="open" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4">
        {{-- backdrop --}}
        <div x-show="open" x-transition.opacity x-on:click="open = false"
            class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

        {{-- panel --}}
        <div x-show="open" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95" role="dialog" aria-modal="true"
            class="relative w-full max-w-sm rounded-xl border border-indigo-200 bg-indigo-50 p-6 shadow-xl dark:border-slate-700 dark:bg-slate-900">

            <h2 class="text-lg font-bold text-indigo-700 dark:text-indigo-500">Login required</h2>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                You need to be logged in to do this. Go to the login page?
            </p>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" x-on:click="open = false"
                    class="cursor-pointer rounded-md bg-white px-3 py-1.5 text-sm font-semibold text-slate-700 transition hover:bg-indigo-100 dark:bg-slate-800 dark:text-slate-300">
                    Cancel
                </button>
                <a :href="'{{ route('auth.login') }}?intended=' + encodeURIComponent(window.location.href)"
                    class="rounded-md bg-indigo-600 px-3 py-1.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                    Go to login
                </a>
            </div>
        </div>
    </div>
</div>