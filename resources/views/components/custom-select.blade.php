@props([
    'name',
    'id' => null,
    'options' => [],
    'selected' => '',
    'placeholder' => 'Pilih opsi',
    'required' => false,
])

@php
    $id = $id ?: $name;
    $normalizedOptions = collect($options)->map(function ($option) {
        return [
            'value' => (string) ($option['value'] ?? ''),
            'label' => (string) ($option['label'] ?? ''),
        ];
    })->values()->all();

    $initialValue = (string) old($name, $selected ?? '');
@endphp

<div
    class="relative w-full"
    x-data="{
        open: false,
        selected: @js($initialValue),
        options: @js($normalizedOptions),
        activeIndex: -1,
        get selectedOption() {
            return this.options.find(option => String(option.value) === String(this.selected));
        },
        choose(option) {
            this.selected = String(option.value);
            this.open = false;
            this.activeIndex = this.options.findIndex(item => String(item.value) === this.selected);
        },
        openMenu() {
            this.open = true;
            this.activeIndex = Math.max(0, this.options.findIndex(option => String(option.value) === String(this.selected)));
        },
        move(direction) {
            if (!this.open) {
                this.openMenu();
                return;
            }
            const next = this.activeIndex + direction;
            this.activeIndex = Math.max(0, Math.min(this.options.length - 1, next));
        },
        selectActive() {
            if (this.activeIndex >= 0 && this.options[this.activeIndex]) {
                this.choose(this.options[this.activeIndex]);
            }
        }
    }"
    @click.outside="open = false"
    @keydown.escape.stop="open = false"
>
    <input type="hidden" name="{{ $name }}" :value="selected">

    <button
        id="{{ $id }}"
        type="button"
        class="flex w-full items-center justify-between gap-3 rounded-xl border border-[#E4E8F5] bg-[#F8F9FF] px-4 py-3 text-left text-sm text-[#35416B] shadow-sm transition hover:border-[#C9D2F5] hover:bg-white focus:border-[#526FE5] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#526FE5]/10"
        :aria-expanded="open.toString()"
        aria-haspopup="listbox"
        @click="open = !open; if (open) openMenu()"
        @keydown.arrow-down.prevent="move(1)"
        @keydown.arrow-up.prevent="move(-1)"
        @keydown.enter.prevent="open ? selectActive() : openMenu()"
        @keydown.space.prevent="open ? selectActive() : openMenu()"
    >
        <span
            class="min-w-0 flex-1 truncate"
            :class="selectedOption ? 'font-medium text-[#26345C]' : 'text-[#929BB7]'"
            x-text="selectedOption ? selectedOption.label : @js($placeholder)"
        ></span>

        <svg
            class="h-4 w-4 shrink-0 text-[#8791AD] transition-transform duration-200"
            :class="open ? 'rotate-180 text-[#526FE5]' : ''"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="2"
        >
            <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/>
        </svg>
    </button>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 translate-y-1 scale-[0.98]"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-1 scale-[0.98]"
        style="display: none;"
        class="absolute left-0 right-0 top-full z-[70] mt-2 max-h-64 overflow-y-auto rounded-2xl border border-[#E8EBF7] bg-white p-1.5 shadow-[0_12px_30px_rgba(38,52,92,0.14)]"
        role="listbox"
        aria-labelledby="{{ $id }}"
    >
        <template x-for="(option, index) in options" :key="String(option.value) + '-' + index">
            <button
                type="button"
                role="option"
                class="flex w-full items-center justify-between gap-3 rounded-xl px-3.5 py-3 text-left text-sm transition"
                :class="[
                    String(option.value) === String(selected)
                        ? 'bg-[#EEF0FF] font-bold text-[#526FE5]'
                        : 'text-[#35416B] hover:bg-[#F6F7FF]',
                    activeIndex === index ? 'ring-1 ring-inset ring-[#DCE2FF]' : ''
                ]"
                :aria-selected="(String(option.value) === String(selected)).toString()"
                @mouseenter="activeIndex = index"
                @click="choose(option)"
                x-text="option.label"
            ></button>
        </template>

        <div
            x-show="options.length === 0"
            class="px-3.5 py-3 text-sm text-[#929BB7]"
        >
            Tidak ada pilihan
        </div>
    </div>
</div>
