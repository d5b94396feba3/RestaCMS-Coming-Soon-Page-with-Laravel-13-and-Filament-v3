<x-filament-panels::page>
    <style>
        /* Outer Table Card Container */
        .category-card {
            background-color: #ffffff;
            border-radius: 0.75rem;
            border: 1px solid rgb(var(--gray-200, 229 231 235));
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-top: 0.5rem;
        }

        :is(.dark .category-card) {
            background-color: rgb(var(--gray-900, 17 24 39));
            border-color: rgb(var(--gray-800, 31 41 55));
        }

        /* Top Search & Filter Bar */
        .category-toolbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 0.75rem 1.25rem;
            background-color: #24201e;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .search-input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-input-wrapper svg {
            position: absolute;
            left: 0.625rem;
            width: 1rem;
            height: 1rem;
            color: #9ca3af;
            pointer-events: none;
        }

        .search-input {
            padding: 0.375rem 0.75rem 0.375rem 2.25rem;
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 0.375rem;
            color: #ffffff;
            font-size: 0.875rem;
            outline: none;
            transition: border-color 0.15s ease;
            width: 220px;
        }

        .search-input:focus {
            border-color: rgb(var(--primary-500, 245 158 11));
        }

        .search-input::placeholder {
            color: #9ca3af;
        }

        /* Table Header Row */
        .category-table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.875rem 1.25rem;
            background-color: #24201e;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.875rem;
            font-weight: 600;
            color: #ffffff;
            letter-spacing: normal;
            text-transform: none;
        }

        /* List & Row Borders */
        .category-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .category-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem 1.25rem;
            background-color: #ffffff;
            border-bottom: 1px solid rgb(var(--gray-200, 229 231 235));
            transition: background-color 0.15s ease;
        }

        :is(.dark .category-row) {
            background-color: rgb(var(--gray-900, 17 24 39));
            border-bottom-color: rgb(var(--gray-800, 31 41 55));
        }

        .category-row:last-child {
            border-bottom: none;
        }

        .category-row:hover {
            background-color: rgba(249, 250, 251, 0.8);
        }

        :is(.dark .category-row:hover) {
            background-color: rgba(31, 41, 55, 0.4);
        }

        .category-empty-row {
            justify-content: center;
            text-align: center;
            color: rgb(var(--gray-500, 107 114 128));
            padding: 1.5rem 1.25rem;
        }

        /* Category Name & Left Alignment */
        .category-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .category-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: rgb(var(--gray-950, 3 7 18));
        }

        :is(.dark .category-title) {
            color: rgb(var(--gray-100, 243 244 246));
        }

        /* Always-Visible Drag Handle */
        .drag-handle {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.375rem;
            border-radius: 0.375rem;
            color: rgb(var(--gray-400, 156 163 175));
            cursor: grab;
            transition: all 0.15s ease;
        }

        .drag-handle:active {
            cursor: grabbing;
        }

        .drag-handle:hover {
            background-color: rgba(245, 158, 11, 0.12);
            color: #d97706;
        }

        :is(.dark .drag-handle:hover) {
            background-color: rgba(245, 158, 11, 0.2);
            color: #fbbf24;
        }

        /* Edit Button using Filament Theme Primary Color */
        .edit-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.375rem 0.75rem;
            border-radius: 0.375rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: rgb(var(--primary-600, 217 119 6));
            text-decoration: none;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .edit-btn:hover {
            background-color: rgba(245, 158, 11, 0.1);
            color: rgb(var(--primary-700, 180 83 9));
        }

        :is(.dark .edit-btn) {
            color: rgb(var(--primary-400, 251 191 36));
        }

        :is(.dark .edit-btn:hover) {
            background-color: rgba(245, 158, 11, 0.2);
            color: rgb(var(--primary-300, 253 230 138));
        }

        /* Footer & Pagination Styling */
        .category-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 1.25rem;
            background-color: #24201e;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.875rem;
            color: #ffffff;
        }

        .footer-controls {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .per-page-label {
            font-size: 0.75rem;
            color: #d1d5db;
            margin-right: 0.5rem;
        }

        .per-page-select {
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 0.375rem;
            color: #ffffff;
            padding: 0.375rem 1.75rem 0.375rem 0.75rem;
            min-width: 68px;
            font-size: 0.875rem;
            outline: none;
            cursor: pointer;
            transition: border-color 0.15s ease;
        }

        .per-page-select:focus {
            border-color: rgb(var(--primary-500, 245 158 11));
        }

        .per-page-select option {
            background-color: #24201e;
            color: #ffffff;
        }

        /* Drag & Drop Feedback States */
        .sortable-ghost-item {
            opacity: 0.4;
            background-color: rgba(245, 158, 11, 0.08) !important;
            border-left: 3px solid rgb(var(--primary-500, 245 158 11)) !important;
        }

        .sortable-drag-item {
            background-color: #ffffff !important;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        :is(.dark .sortable-drag-item) {
            background-color: rgb(var(--gray-900, 17 24 39)) !important;
        }

        /* Target Livewire generated pagination text to force spacing before the page buttons */
        .pagination-wrapper div p {
            margin-right: 0.5rem !important;
            padding-right: 0.5rem !important;
            display: inline-block;
        }
    </style>

    <div class="category-card">
        <!-- Search Toolbar -->
        <div class="category-toolbar">
            <div class="search-input-wrapper">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search..." class="search-input">
            </div>
        </div>

        <!-- Table Header -->
        <div class="category-table-header">
            <span>Category Name</span>
            <span>Action</span>
        </div>

        <!-- Table Body List -->
        <ul id="sortable-categories" class="category-list">
            @forelse ($this->categories as $category)
                <li data-id="{{ $category->id }}" class="category-row">
                    <div class="category-left">
                        <!-- Drag Handle -->
                        <span class="drag-handle">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 8h16M4 16h16"></path>
                            </svg>
                        </span>
                        <span class="category-title">
                            {{ $category->name }}
                        </span>
                    </div>

                    <!-- Edit Button -->
                    <a href="{{ \App\Filament\Resources\CategoryResource::getUrl('edit', ['record' => $category]) }}" class="edit-btn">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Edit
                    </a>
                </li>
            @empty
                <li class="category-row category-empty-row">
                    No categories found.
                </li>
            @endforelse
        </ul>

        <!-- Table Footer -->
        <div class="category-footer">
            <div>
                Showing {{ $this->categories->count() }} {{ \Illuminate\Support\Str::plural('result', $this->categories->count()) }}
            </div>
        </div>
    </div>

    <!-- Livewire Sortable Script with Rapid Reorder Fix -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const el = document.getElementById('sortable-categories');
            if (el) {
                let sortableInstance = new Sortable(el, {
                    handle: '.drag-handle',
                    animation: 150,
                    ghostClass: 'sortable-ghost-item',
                    dragClass: 'sortable-drag-item',
                    onEnd: function () {
                        // Disable dragging temporarily while the request processes to avoid race-condition reverts
                        sortableInstance.option('disabled', true);

                        const order = Array.from(el.querySelectorAll('li')).map(item => item.getAttribute('data-id'));
                        
                        @this.call('reorderCategories', order).then(() => {
                            sortableInstance.option('disabled', false);
                        }).catch(() => {
                            sortableInstance.option('disabled', false);
                        });
                    }
                });
            }
        });
    </script>
</x-filament-panels::page>