<div
    x-data="{
        show: false,
        actionUrl: '',
        title: 'Hapus Data?',
        message: 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.',
        open(url, title = null, message = null) {
            this.actionUrl = url;
            if (title) this.title = title;
            if (message) this.message = message;
            this.show = true;
            document.body.classList.add('overflow-y-hidden');
        },
        close() {
            this.show = false;
            document.body.classList.remove('overflow-y-hidden');
        }
    }"
    x-on:open-delete-modal.window="open($event.detail.url, $event.detail.title, $event.detail.message)"
    x-on:close-delete-modal.window="close()"
    x-show="show"
    x-cloak
    class="fixed inset-0 z-[100] flex items-center justify-center p-4 overflow-y-auto"
    style="display: none;"
>
    <!-- Backdrop -->
    <div
        x-show="show"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-slate-950/45 backdrop-blur-sm transition-opacity"
        @click="close()"
    ></div>

    <!-- Panel -->
    <div
        x-show="show"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        class="relative w-full max-w-md transform rounded-3xl bg-white/90 dark:bg-slate-900/90 border border-white/20 dark:border-slate-800/40 p-6 shadow-2xl backdrop-blur-xl transition-all"
    >
        <div class="flex flex-col items-center text-center">
            <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-red-50 dark:bg-red-500/10 text-red-600 dark:text-red-400 ring-1 ring-red-100 dark:ring-red-500/20">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
            
            <h3 class="mt-4 text-lg font-bold tracking-tight text-slate-900 dark:text-slate-100" x-text="title"></h3>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 leading-relaxed" x-text="message"></p>
        </div>

        <form :action="actionUrl" method="POST" class="mt-6 flex justify-end gap-3">
            @csrf
            @method('DELETE')
            
            <button
                type="button"
                class="btn-secondary text-xs font-semibold py-2 px-4 rounded-xl"
                @click="close()"
            >
                Batal
            </button>
            
            <button
                type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition-all duration-150 hover:bg-red-700"
            >
                Hapus
            </button>
        </form>
    </div>
</div>
