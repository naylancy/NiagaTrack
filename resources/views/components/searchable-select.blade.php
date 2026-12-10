@props([
    'name',
    'options' => [],
    'selected' => null,
    'placeholder' => '-- Pilih Opsi --',
    'required' => false,
    'id' => null,
])

@php
    $inputDomId = $id ?? 'searchable_select_' . $name . '_' . uniqid();
    $initialSelected = old($name, $selected);
    $initialSelectedLabel = $placeholder;

    // Check if initial selected matches any option
    foreach ($options as $opt) {
        $optId = is_array($opt) ? ($opt['id'] ?? '') : ($opt->id ?? '');
        if ((string)$optId === (string)$initialSelected) {
            $initialSelectedLabel = is_array($opt) ? ($opt['label'] ?? $opt['name'] ?? '') : ($opt->label ?? $opt->name ?? '');
            if (is_array($opt) && !empty($opt['sub'])) {
                $initialSelectedLabel .= ' (' . $opt['sub'] . ')';
            } elseif (is_object($opt) && !empty($opt->sub)) {
                $initialSelectedLabel .= ' (' . $opt->sub . ')';
            }
            break;
        }
    }
@endphp

<div x-data="{
        open: false,
        search: '',
        selectedId: '{{ $initialSelected }}',
        selectedLabel: '{{ addslashes($initialSelectedLabel) }}',
        placeholder: '{{ addslashes($placeholder) }}',
        items: [
            @foreach($options as $opt)
                @php
                    $optId = is_array($opt) ? ($opt['id'] ?? '') : ($opt->id ?? '');
                    $optLabel = is_array($opt) ? ($opt['label'] ?? $opt['name'] ?? '') : ($opt->label ?? $opt->name ?? '');
                    $optSub = is_array($opt) ? ($opt['sub'] ?? '') : ($opt->sub ?? '');
                @endphp
                {
                    id: '{{ $optId }}',
                    label: '{{ addslashes($optLabel) }}',
                    sub: '{{ addslashes($optSub) }}',
                    searchKey: '{{ strtolower(addslashes($optLabel . ' ' . $optSub)) }}'
                },
            @endforeach
        ],
        get filteredItems() {
            if (!this.search.trim()) return this.items;
            const q = this.search.toLowerCase().trim();
            return this.items.filter(i => i.searchKey.includes(q));
        },
        select(item) {
            this.selectedId = item.id;
            this.selectedLabel = item.label + (item.sub ? ' (' + item.sub + ')' : '');
            this.open = false;
            this.search = '';
            $dispatch('change', { name: '{{ $name }}', value: item.id });
        },
        clear() {
            this.selectedId = '';
            this.selectedLabel = this.placeholder;
            this.open = false;
            this.search = '';
            $dispatch('change', { name: '{{ $name }}', value: '' });
        }
    }"
    @click.outside="open = false"
    class="relative w-full text-xs">

    <!-- Hidden Native Input for Form Submission -->
    <input type="hidden"
           name="{{ $name }}"
           id="{{ $inputDomId }}"
           :value="selectedId"
           {{ $required ? 'required' : '' }}>

    <!-- Trigger Button -->
    <button type="button"
            @click="open = !open; if(open) { $nextTick(() => $refs.searchInput.focus()); }"
            class="w-full flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl border transition-colors text-left font-medium shadow-xs"
            :class="open ? 'border-emerald-500 ring-2 ring-emerald-500/20 bg-white dark:bg-slate-800' : 'border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 hover:border-slate-400 dark:hover:border-slate-600'">
        
        <span class="truncate block"
              :class="selectedId ? 'text-slate-900 dark:text-white font-semibold' : 'text-slate-400 dark:text-slate-500'"
              x-text="selectedLabel"></span>

        <div class="flex items-center gap-1 shrink-0 text-slate-400">
            <template x-if="selectedId && !{{ $required ? 'true' : 'false' }}">
                <span @click.stop="clear()" class="hover:text-rose-500 p-0.5 rounded cursor-pointer" title="Hapus pilihan">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </span>
            </template>
            <svg class="w-4 h-4 transition-transform duration-200" :class="open ? 'rotate-180 text-emerald-500' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </div>
    </button>

    <!-- Dropdown Modal / Popup List with Search Input -->
    <div x-show="open"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 translate-y-1 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-1 scale-95"
         class="absolute z-50 left-0 right-0 mt-1.5 bg-white dark:bg-[#111827] border border-slate-200 dark:border-slate-700 rounded-2xl shadow-xl overflow-hidden max-h-72 flex flex-col"
         style="display: none;">
        
        <!-- Search Input Bar -->
        <div class="p-2 border-b border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/50 sticky top-0 z-10">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input type="text"
                       x-ref="searchInput"
                       x-model="search"
                       @keydown.escape="open = false"
                       placeholder="Ketik untuk mencari (ASC)..."
                       class="w-full pl-8 pr-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-xs text-slate-800 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            </div>
        </div>

        <!-- Options List -->
        <div class="overflow-y-auto flex-1 divide-y divide-slate-50 dark:divide-slate-800/60 p-1">
            <template x-for="item in filteredItems" :key="item.id">
                <button type="button"
                        @click="select(item)"
                        class="w-full text-left px-3 py-2 rounded-xl flex items-center justify-between gap-2 hover:bg-emerald-50 dark:hover:bg-emerald-950/30 transition-colors group"
                        :class="selectedId == item.id ? 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 font-bold' : 'text-slate-700 dark:text-slate-200'">
                    
                    <div class="truncate flex-1">
                        <span x-text="item.label" class="block truncate"></span>
                        <template x-if="item.sub">
                            <span x-text="item.sub" class="text-[10px] text-slate-400 dark:text-slate-500 block truncate"></span>
                        </template>
                    </div>

                    <template x-if="selectedId == item.id">
                        <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </template>
                </button>
            </template>

            <!-- Empty Search State -->
            <template x-if="filteredItems.length === 0">
                <div class="p-4 text-center text-slate-400 text-xs italic">
                    Tidak ada hasil yang cocok dengan kata kunci "<span x-text="search" class="font-bold"></span>".
                </div>
            </template>
        </div>

    </div>
</div>

