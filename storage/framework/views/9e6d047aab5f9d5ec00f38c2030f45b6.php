<aside class="bg-gray-800 text-white min-h-screen admin-sidebar border-r border-gray-700" style="width: 260px;">
    <div class="p-4">
        <!-- Logo & Brand -->
        <div class="flex items-center mb-8">
            <div class="bg-blue-600 rounded-lg p-2 mr-3">
                <i class="fas fa-graduation-cap text-white text-xl"></i>
            </div>
            <div>
                <h3 class="text-white font-bold">School Admin</h3>
                <p class="text-gray-400 text-xs">Management System</p>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="space-y-2">
            <!-- Main Dashboard -->
            <?php if (isset($component)) { $__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6 = $attributes; } ?>
<?php $component = App\View\Components\Admin\Sidelink::resolve(['href' => ''.e(route('admin.dashboard')).'','icon' => 'fas fa-home','title' => 'Dashboard','active' => request()->routeIs('admin.dashboard')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.sidelink'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Admin\Sidelink::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6)): ?>
<?php $attributes = $__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6; ?>
<?php unset($__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6)): ?>
<?php $component = $__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6; ?>
<?php unset($__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6); ?>
<?php endif; ?>
            
            <!-- Data Management Section -->
            <div class="mt-6 mb-3">
                <h6 class="text-gray-400 text-xs font-semibold uppercase tracking-wider px-3">Data Management</h6>
            </div>
            
            <?php if (isset($component)) { $__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6 = $attributes; } ?>
<?php $component = App\View\Components\Admin\Sidelink::resolve(['href' => ''.e(route('dashboard.students.index')).'','icon' => 'fas fa-user-graduate','title' => 'Students','active' => request()->routeIs('dashboard.students.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.sidelink'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Admin\Sidelink::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6)): ?>
<?php $attributes = $__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6; ?>
<?php unset($__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6)): ?>
<?php $component = $__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6; ?>
<?php unset($__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6); ?>
<?php endif; ?>
            
            <?php if (isset($component)) { $__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6 = $attributes; } ?>
<?php $component = App\View\Components\Admin\Sidelink::resolve(['href' => ''.e(route('admin.teachers.index')).'','icon' => 'fas fa-chalkboard-teacher','title' => 'Teachers','active' => request()->routeIs('admin.teachers.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.sidelink'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Admin\Sidelink::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6)): ?>
<?php $attributes = $__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6; ?>
<?php unset($__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6)): ?>
<?php $component = $__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6; ?>
<?php unset($__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6); ?>
<?php endif; ?>
            
            <?php if (isset($component)) { $__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6 = $attributes; } ?>
<?php $component = App\View\Components\Admin\Sidelink::resolve(['href' => ''.e(route('admin.classrooms.index')).'','icon' => 'fas fa-door-open','title' => 'Classrooms','active' => request()->routeIs('admin.classrooms.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.sidelink'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Admin\Sidelink::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6)): ?>
<?php $attributes = $__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6; ?>
<?php unset($__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6)): ?>
<?php $component = $__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6; ?>
<?php unset($__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6); ?>
<?php endif; ?>
            
            <?php if (isset($component)) { $__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6 = $attributes; } ?>
<?php $component = App\View\Components\Admin\Sidelink::resolve(['href' => ''.e(route('admin.subjects.index')).'','icon' => 'fas fa-book-open','title' => 'Subjects','active' => request()->routeIs('admin.subjects.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.sidelink'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Admin\Sidelink::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6)): ?>
<?php $attributes = $__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6; ?>
<?php unset($__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6)): ?>
<?php $component = $__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6; ?>
<?php unset($__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6); ?>
<?php endif; ?>
            
            <?php if (isset($component)) { $__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6 = $attributes; } ?>
<?php $component = App\View\Components\Admin\Sidelink::resolve(['href' => ''.e(route('admin.guardians.index')).'','icon' => 'fas fa-user-friends','title' => 'Guardians','active' => request()->routeIs('admin.guardians.*')] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.sidelink'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Admin\Sidelink::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6)): ?>
<?php $attributes = $__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6; ?>
<?php unset($__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6)): ?>
<?php $component = $__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6; ?>
<?php unset($__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6); ?>
<?php endif; ?>
            
            <!-- System Section -->
            <div class="mt-6 mb-3">
                <h6 class="text-gray-400 text-xs font-semibold uppercase tracking-wider px-3">System</h6>
            </div>
            
            <?php if (isset($component)) { $__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6 = $attributes; } ?>
<?php $component = App\View\Components\Admin\Sidelink::resolve(['href' => '#','icon' => 'fas fa-cog','title' => 'Settings'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.sidelink'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Admin\Sidelink::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6)): ?>
<?php $attributes = $__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6; ?>
<?php unset($__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6)): ?>
<?php $component = $__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6; ?>
<?php unset($__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6); ?>
<?php endif; ?>
            
            <?php if (isset($component)) { $__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6 = $attributes; } ?>
<?php $component = App\View\Components\Admin\Sidelink::resolve(['href' => ''.e(route('home')).'','icon' => 'fas fa-external-link-alt','title' => 'Visit Site'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.sidelink'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Admin\Sidelink::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6)): ?>
<?php $attributes = $__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6; ?>
<?php unset($__attributesOriginal164c042fc5a4ac72912ab6310f7ab8f6); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6)): ?>
<?php $component = $__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6; ?>
<?php unset($__componentOriginal164c042fc5a4ac72912ab6310f7ab8f6); ?>
<?php endif; ?>
        </nav>
    </div>
</aside><?php /**PATH D:\Nandita Meddina\Sekul\Laravel\laravel-project\resources\views/components/admin/sidebar.blade.php ENDPATH**/ ?>