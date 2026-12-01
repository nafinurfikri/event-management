@props([
    'url' => '#',
    'label' => 'Copy Link',
])

<div class="relative inline-flex items-center gap-1.5">
    <button
        type="button"
        data-copy-url="{{ $url }}"
        class="btn-copy-link cursor-pointer inline-flex items-center gap-1 rounded border border-primary/30 bg-primary-container px-2.5 py-1 font-label text-label-sm text-on-primary-container transition-colors duration-state-change ease-state-change hover:bg-primary hover:text-on-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
    >
        <span class="material-symbols-outlined text-[15px]" aria-hidden="true">content_copy</span>
        {{ $label }}
    </button>
    <span
        role="status"
        class="copied-badge reg-copied-badge hidden items-center gap-1 rounded-full border border-success/30 bg-success-container px-2 py-0.5 font-label text-label-sm text-on-success-container"
    >
        <span class="material-symbols-outlined text-[14px]" aria-hidden="true">check</span>
        Tersalin!
    </span>
</div>
