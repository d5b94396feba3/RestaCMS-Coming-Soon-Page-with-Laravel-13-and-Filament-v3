<x-filament-panels::page>
    <style>
        /* Outer Table Card Container */
        .menu-item-card {
            background-color: #ffffff;
            border-radius: 0.75rem;
            border: 1px solid rgb(var(--gray-200, 229 231 235));
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-top: 0.5rem;
        }

        :is(.dark .menu-item-card) {
            background-color: rgb(var(--gray-900, 17 24 39));
            border-color: rgb(var(--gray-800, 31 41 55));
        }

        /* Category Navigation Bar */
        .category-tabs-bar {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            overflow-x: auto;
            padding: 0.875rem 1.25rem;
            background-color: #1c1817;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            scrollbar-width: thin;
        }

        .category-tab-btn {
            display: inline-flex;
            align-items: center;
            padding: 0.375rem 0.875rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            white-space: nowrap;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.15s ease;
            background-color: rgba(255, 255, 255, 0.06);
            color: #d1d5db;
        }

        .category-tab-btn:hover {
            background-color: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }

        .category-tab-btn.active {
            background-color: rgb(var(--primary-600, 217 119 6));
            color: #ffffff;
            border-color: rgb(var(--primary-500, 245 158 11));
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        /* Top Search & Filter Bar */
        .menu-item-toolbar {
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
        .menu-item-table-header {
            display: grid;
            grid-template-columns: minmax(180px, 1.8fr) minmax(140px, 1.2fr) minmax(160px, 1.4fr) 140px 90px 90px;
            gap: 1rem;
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
        .menu-item-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .menu-item-row {
            display: grid;
            grid-template-columns: minmax(180px, 1.8fr) minmax(140px, 1.2fr) minmax(160px, 1.4fr) 140px 90px 90px;
            gap: 1rem;
            align-items: center;
            padding: 0.75rem 1.25rem;
            background-color: #ffffff;
            border-bottom: 1px solid rgb(var(--gray-200, 229 231 235));
            transition: background-color 0.15s ease;
        }

        :is(.dark .menu-item-row) {
            background-color: rgb(var(--gray-900, 17 24 39));
            border-bottom-color: rgb(var(--gray-800, 31 41 55));
        }

        .menu-item-row:last-child {
            border-bottom: none;
        }

        .menu-item-row:hover {
            background-color: rgba(249, 250, 251, 0.8);
        }

        :is(.dark .menu-item-row:hover) {
            background-color: rgba(31, 41, 55, 0.4);
        }

        .menu-item-empty-row {
            display: flex;
            justify-content: center;
            text-align: center;
            color: rgb(var(--gray-500, 107 114 128));
            padding: 1.5rem 1.25rem;
        }

        /* Menu Item Name & Left Alignment */
        .menu-item-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .menu-item-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: rgb(var(--gray-950, 3 7 18));
        }

        :is(.dark .menu-item-title) {
            color: rgb(var(--gray-100, 243 244 246));
        }

        /* Category Badges */
        .category-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 0.375rem;
            align-items: center;
        }

        .category-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.125rem 0.5rem;
            border-radius: 0.375rem;
            font-size: 0.75rem;
            font-weight: 500;
            background-color: rgba(245, 158, 11, 0.12);
            color: #d97706;
            border: 1px solid rgba(245, 158, 11, 0.25);
        }

        :is(.dark .category-badge) {
            background-color: rgba(245, 158, 11, 0.18);
            color: #fbbf24;
            border-color: rgba(245, 158, 11, 0.3);
        }

        .no-category-text {
            font-size: 0.75rem;
            color: rgb(var(--gray-400, 156 163 175));
            font-style: italic;
        }

        /* Pricing UX Styling */
        .pricing-cell {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .single-price {
            font-size: 0.875rem;
            font-weight: 600;
            color: rgb(var(--gray-900, 17 24 39));
        }

        :is(.dark .single-price) {
            color: rgb(var(--gray-100, 243 244 246));
        }

        .pricing-pill-container {
            display: flex;
            flex-wrap: wrap;
            gap: 0.375rem;
        }

        .price-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.125rem 0.5rem;
            border-radius: 0.375rem;
            font-size: 0.75rem;
            background-color: rgb(var(--gray-100, 243 244 246));
            border: 1px solid rgb(var(--gray-200, 229 231 235));
        }

        :is(.dark .price-pill) {
            background-color: rgb(var(--gray-800, 31 41 55));
            border-color: rgb(var(--gray-700, 55 65 81));
        }

        .price-size-label {
            color: rgb(var(--gray-600, 75 85 99));
            font-weight: 500;
        }

        :is(.dark .price-size-label) {
            color: rgb(var(--gray-300, 209 213 219));
        }

        .price-size-val {
            font-weight: 700;
            color: rgb(var(--gray-950, 3 7 18));
        }

        :is(.dark .price-size-val) {
            color: #ffffff;
        }

        /* Toggle Button Cell Styling */
        .toggle-cell {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .toggle-switch {
            position: relative;
            display: inline-flex;
            height: 1.375rem;
            width: 2.5rem;
            flex-shrink: 0;
            cursor: pointer;
            border-radius: 9999px;
            border: 2px solid transparent;
            transition: background-color 0.2s ease-in-out;
            outline: none;
        }

        .toggle-switch-handle {
            pointer-events: none;
            display: inline-block;
            height: 1.125rem;
            width: 1.125rem;
            transform: translateX(0);
            border-radius: 9999px;
            background-color: #ffffff;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.2);
            transition: transform 0.2s ease-in-out;
        }

        .toggle-switch.active-special {
            background-color: #f59e0b;
        }

        .toggle-switch.active-special .toggle-switch-handle {
            transform: translateX(1.125rem);
        }

        .toggle-switch.active-available {
            background-color: #10b981;
        }

        .toggle-switch.active-available .toggle-switch-handle {
            transform: translateX(1.125rem);
        }

        .toggle-switch.inactive {
            background-color: #6b7280;
        }

        /* Action Column */
        .menu-item-action-cell {
            display: flex;
            justify-content: flex-end;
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

        /* Edit Button */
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
        .menu-item-footer {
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

        .pagination-wrapper div p {
            margin-right: 0.5rem !important;
            padding-right: 0.5rem !important;
            display: inline-block;
        }

        /* Mobile-Only Responsive Styles */
        @media (max-width: 965px) {
            .table-responsive-wrapper {
                width: 100%;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .table-min-width-container {
                min-width: 800px;
            }

            .menu-item-toolbar {
                padding: 0.5rem 0.75rem;
            }

            .search-input-wrapper {
                width: 100%;
            }

            .search-input {
                width: 100%;
                font-size: 0.75rem;
                padding-top: 0.25rem;
                padding-bottom: 0.25rem;
            }

            .category-tabs-bar {
                padding: 0.5rem 0.75rem;
                gap: 0.375rem;
            }

            .category-tab-btn {
                padding: 0.25rem 0.625rem;
                font-size: 0.7rem;
            }

            .menu-item-footer {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.75rem;
                padding: 0.5rem 0.75rem;
                font-size: 0.75rem;
            }

            .footer-controls {
                width: 100%;
                justify-content: space-between;
                gap: 0.5rem;
                flex-wrap: wrap;
            }

            .per-page-select {
                padding: 0.25rem 1.25rem 0.25rem 0.5rem;
                font-size: 0.75rem;
                min-width: 55px;
            }

            .per-page-label {
                font-size: 0.7rem;
            }

            .pagination-wrapper nav {
                display: inline-flex;
                align-items: center;
                gap: 0.25rem;
            }

            .pagination-wrapper button,
            .pagination-wrapper a,
            .pagination-wrapper span {
                padding: 0.25rem 0.5rem !important;
                font-size: 0.75rem !important;
                border-radius: 0.375rem !important;
                line-height: 1rem !important;
            }

            .pagination-wrapper svg {
                width: 0.875rem !important;
                height: 0.875rem !important;
            }
        }
    </style>

    <div class="menu-item-card">
        <!-- Category Filter Tabs Bar -->
        <div class="category-tabs-bar">
            <button 
                wire:click="selectCategory(null)" 
                type="button" 
                class="category-tab-btn {{ trim($search) === '' && is_null($selectedCategory) ? 'active' : '' }}">
                All Categories
            </button>

            @foreach($this->categories as $category)
                <button 
                    wire:click="selectCategory('{{ $category->id }}')" 
                    type="button" 
                    class="category-tab-btn {{ trim($search) === '' && (string)$selectedCategory === (string)$category->id ? 'active' : '' }}">
                    {{ $category->name }}
                </button>
            @endforeach
        </div>

        <!-- Search Toolbar -->
        <div class="menu-item-toolbar">
            <div class="search-input-wrapper">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search all categories..." class="search-input">
            </div>
        </div>

        <!-- Table Responsive Outer Container -->
        <div class="table-responsive-wrapper">
            <div class="table-min-width-container">
                <!-- Table Header -->
                <div class="menu-item-table-header">
                    <span>Dish Name</span>
                    <span>Categories</span>
                    <span>Pricing</span>
                    <span style="text-align: center; white-space: nowrap;">Weekday Special</span>
                    <span style="text-align: center;">Available</span>
                    <span style="text-align: right;">Action</span>
                </div>

                <!-- Table Body List -->
                <ul id="sortable-menu-items" class="menu-item-list">
                    @forelse ($this->menuItems as $item)
                        <li data-id="{{ $item->id }}" class="menu-item-row">
                            <!-- Dish Name & Drag Handle -->
                            <div class="menu-item-left">
                                <span class="drag-handle">
                                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 8h16M4 16h16"></path>
                                    </svg>
                                </span>
                                <span class="menu-item-title">
                                    {{ $item->name }}
                                </span>
                            </div>

                            <!-- Category Column -->
                            <div class="category-badges">
                                @forelse ($item->categories as $category)
                                    <span class="category-badge">
                                        {{ $category->name }}
                                    </span>
                                @empty
                                    <span class="no-category-text">Unassigned</span>
                                @endforelse
                            </div>

                            <!-- Pricing Standard & Multiple Portion Options Column -->
                            <div class="pricing-cell">
                                @php
                                    // Normalize sizes to an array regardless of whether it comes from JSON column or HasMany relationship
                                    $sizes = is_string($item->sizes) ? json_decode($item->sizes, true) : $item->sizes;
                                    if (is_object($sizes) && method_exists($sizes, 'toArray')) {
                                        $sizes = $sizes->toArray();
                                    }
                                @endphp

                                @if (!empty($sizes) && is_array($sizes) && count($sizes) > 0)
                                    @if (count($sizes) === 1)
                                        <span class="single-price">
                                            ${{ number_format($sizes[0]['price'] ?? 0, 2) }}
                                        </span>
                                    @else
                                        <div class="pricing-pill-container">
                                            @foreach ($sizes as $size)
                                                <div class="price-pill">
                                                    <span class="price-size-label">{{ $size['name'] ?? 'Size' }}:</span>
                                                    <span class="price-size-val">${{ number_format($size['price'] ?? 0, 2) }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                @elseif ($item->price)
                                    <span class="single-price">
                                        ${{ number_format($item->price, 2) }}
                                    </span>
                                @else
                                    <span class="no-category-text">N/A</span>
                                @endif
                            </div>

                            <!-- Weekday Special Direct Auto-Save Toggle -->
                            <div class="toggle-cell">
                                <button 
                                    wire:click="toggleIsWeekdaySpecial({{ $item->id }})" 
                                    type="button" 
                                    class="toggle-switch {{ $item->is_weekday_special ? 'active-special' : 'inactive' }}"
                                    title="Toggle Weekday Special">
                                    <span class="toggle-switch-handle"></span>
                                </button>
                            </div>

                            <!-- Availability Direct Auto-Save Toggle -->
                            <div class="toggle-cell">
                                <button 
                                    wire:click="toggleIsAvailable({{ $item->id }})" 
                                    type="button" 
                                    class="toggle-switch {{ $item->is_available ? 'active-available' : 'inactive' }}"
                                    title="Toggle Availability">
                                    <span class="toggle-switch-handle"></span>
                                </button>
                            </div>

                            <!-- Edit Action Button -->
                            <div class="menu-item-action-cell">
                                <a href="{{ \App\Filament\Resources\MenuItemResource::getUrl('edit', ['record' => $item]) }}" class="edit-btn">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                    Edit
                                </a>
                            </div>
                        </li>
                    @empty
                        <li class="menu-item-row menu-item-empty-row">
                            No menu items found.
                        </li>
                    @endforelse
                </ul>
            </div>
        </div>

        <!-- Table Footer -->
        <div class="menu-item-footer">
            <div>
                Showing {{ $this->menuItems->count() }} {{ \Illuminate\Support\Str::plural('result', $this->menuItems->count()) }}
                @if(trim($search) !== '')
                    (searching across all categories)
                @endif
            </div>
        </div>
    </div>

    <!-- Livewire Sortable Script with Rapid Reorder Fix -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const el = document.getElementById('sortable-menu-items');
            if (el) {
                let sortableInstance = new Sortable(el, {
                    handle: '.drag-handle',
                    animation: 150,
                    ghostClass: 'sortable-ghost-item',
                    dragClass: 'sortable-drag-item',
                    onEnd: function () {
                        // Temporarily disable dragging while network sync occurs to prevent race condition revert
                        sortableInstance.option('disabled', true);

                        const order = Array.from(el.querySelectorAll('li')).map(item => item.getAttribute('data-id'));

                        @this.call('reorderMenuItems', order).then(() => {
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