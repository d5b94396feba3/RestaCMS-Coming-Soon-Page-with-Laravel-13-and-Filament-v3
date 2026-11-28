<div class="p-4 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/50 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
    <div>
        <h4 class="text-sm font-semibold text-gray-900 dark:text-gray-100">Run System Setup & Clear Cache</h4>
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Executes system maintenance, clears application cache, rebuilds route/view caches, and runs setup tasks.</p>
    </div>

    <a href="{{ url('/system-setup-run') }}"
       target="_blank"
       class="inline-flex items-center justify-center bg-amber-600 hover:bg-amber-500 text-white font-medium px-4 py-2 rounded-lg text-xs uppercase tracking-wider transition shadow-sm whitespace-nowrap">
        Run System Setup
    </a>
</div>