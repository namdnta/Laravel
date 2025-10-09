<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['route']));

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

foreach (array_filter((['route']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    // Handle both specific routes and route patterns
    if (str_contains($route, 'students')) {
        $active = request()->routeIs('students.*');
    } elseif (str_contains($route, 'guardians')) {
        $active = request()->routeIs('guardians.*');
    } else {
        $active = request()->routeIs($route);
    }
?>

<a href="<?php echo e(route($route)); ?>" 
   class="rounded-md px-3 py-2 text-sm font-medium <?php echo e($active ? 'bg-indigo-100 text-indigo-700' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900'); ?>">
    <?php echo e($slot); ?>

</a><?php /**PATH D:\Nandita Meddina\Sekul\Laravel\laravel-project\resources\views/components/nav-link.blade.php ENDPATH**/ ?>