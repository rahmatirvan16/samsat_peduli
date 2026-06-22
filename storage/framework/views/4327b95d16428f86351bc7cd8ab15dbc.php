<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['label']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['label']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div x-data="{ open: true }" class="mb-1">
    <button @click="open = !open" type="button"
            class="flex items-center justify-between w-full px-3 py-2 text-xs font-semibold uppercase tracking-wider text-blue-300/60 hover:text-blue-200 transition-colors">
        <span><?php echo e($label); ?></span>
        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="{ '-rotate-90': !open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>
    <div x-show="open" x-collapse>
        <div class="space-y-0.5">
            <?php echo e($slot); ?>

        </div>
    </div>
</div>
<?php /**PATH /var/www/html/resources/views/components/sidebar-group.blade.php ENDPATH**/ ?>