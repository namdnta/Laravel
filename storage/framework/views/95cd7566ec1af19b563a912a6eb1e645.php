<?php if (isset($component)) { $__componentOriginalf0ba3803d8e60c3bcf4e550b41c25c90 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf0ba3803d8e60c3bcf4e550b41c25c90 = $attributes; } ?>
<?php $component = App\View\Components\Admin\Layout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('admin.layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Admin\Layout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <nav class="flex mb-3" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 text-sm">
                        <li class="inline-flex items-center">
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-gray-400 hover:text-blue-400">
                                <i class="fas fa-home mr-2"></i>Home
                            </a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-gray-500 mx-2"></i>
                                <span class="text-gray-300">Teachers</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <h1 class="text-3xl font-bold text-white">Teachers Management</h1>
                <p class="text-gray-400 mt-1">Manage teaching staff and their assignments</p>
            </div>
            <div class="flex space-x-3">
                <a href="<?php echo e(route('admin.teachers.create')); ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                    <i class="fas fa-plus mr-2"></i>Add Teacher
                </a>
                <button class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center">
                    <i class="fas fa-download mr-2"></i>Export
                </button>
            </div>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="mb-6">
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-search text-gray-400"></i>
            </div>
            <input type="text" id="table-search-teachers" placeholder="Search teachers..." 
                   class="bg-gray-800 border border-gray-700 text-white rounded-lg pl-10 pr-4 py-2 w-full md:w-96 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
    </div>

    <!-- Teachers Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <?php $__empty_1 = true; $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-gray-800 rounded-lg p-6 border border-gray-700 hover:border-gray-600 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-green-600 rounded-full p-3">
                        <i class="fas fa-chalkboard-teacher text-white text-xl"></i>
                    </div>
                    <div class="flex space-x-2">
                        <a href="<?php echo e(route('admin.teachers.show', $teacher->id)); ?>" 
                           class="text-blue-400 hover:text-blue-300 p-2 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="<?php echo e(route('admin.teachers.edit', $teacher->id)); ?>" 
                           class="text-green-400 hover:text-green-300 p-2 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="<?php echo e(route('admin.teachers.destroy', $teacher->id)); ?>" method="POST" class="inline-block">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" 
                                    onclick="return confirm('Are you sure you want to delete this teacher?')"
                                    class="text-red-400 hover:text-red-300 p-2 rounded-lg hover:bg-gray-700">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
                
                <h3 class="text-xl font-semibold text-white mb-2"><?php echo e($teacher->nama ?? $teacher->name); ?></h3>
                
                <div class="space-y-3">
                    <div class="flex items-center text-sm text-gray-300">
                        <i class="fas fa-book mr-2 text-purple-400"></i>
                        <span><?php echo e($teacher->subject->name ?? $teacher->subject->nama ?? 'No Subject'); ?></span>
                    </div>
                    
                    <div class="flex items-center text-sm text-gray-300">
                        <i class="fas fa-envelope mr-2 text-blue-400"></i>
                        <span class="truncate"><?php echo e($teacher->email ?? 'No email'); ?></span>
                    </div>
                    
                    <div class="flex items-center text-sm text-gray-300">
                        <i class="fas fa-phone mr-2 text-green-400"></i>
                        <span><?php echo e($teacher->phone_number ?? $teacher->phone ?? 'No phone'); ?></span>
                    </div>
                    
                    <?php if($teacher->alamat ?? $teacher->address): ?>
                        <div class="flex items-start text-sm text-gray-300">
                            <i class="fas fa-map-marker-alt mr-2 text-red-400 mt-1"></i>
                            <span class="line-clamp-2"><?php echo e(Str::limit($teacher->alamat ?? $teacher->address, 40)); ?></span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="text-xs text-gray-500 pt-2 border-t border-gray-700">
                        Joined: <?php echo e($teacher->created_at->format('M j, Y')); ?>

                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-full">
                <div class="bg-gray-800 rounded-lg p-8 text-center border border-gray-700">
                    <i class="fas fa-chalkboard-teacher text-gray-500 text-4xl mb-4"></i>
                    <h3 class="text-xl font-medium text-gray-300 mb-2">No Teachers Found</h3>
                    <p class="text-gray-500 mb-4">Get started by adding your first teacher.</p>
                    <a href="<?php echo e(route('admin.teachers.create')); ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
                        <i class="fas fa-plus mr-2"></i>Add First Teacher
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if($teachers->hasPages()): ?>
        <div class="mt-8">
            <?php echo e($teachers->links()); ?>

        </div>
    <?php endif; ?>

    <script>
        // Search functionality
        document.getElementById('table-search-teachers').addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const cards = document.querySelectorAll('.grid > div:not(.col-span-full)');
            
            cards.forEach(card => {
                const teacherName = card.querySelector('h3')?.textContent?.toLowerCase() || '';
                const email = card.querySelector('.fa-envelope')?.parentElement?.textContent?.toLowerCase() || '';
                const subject = card.querySelector('.fa-book')?.parentElement?.textContent?.toLowerCase() || '';
                const phone = card.querySelector('.fa-phone')?.parentElement?.textContent?.toLowerCase() || '';
                const address = card.querySelector('.fa-map-marker-alt')?.parentElement?.textContent?.toLowerCase() || '';
                
                if (teacherName.includes(searchValue) || 
                    email.includes(searchValue) || 
                    subject.includes(searchValue) ||
                    phone.includes(searchValue) ||
                    address.includes(searchValue)) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf0ba3803d8e60c3bcf4e550b41c25c90)): ?>
<?php $attributes = $__attributesOriginalf0ba3803d8e60c3bcf4e550b41c25c90; ?>
<?php unset($__attributesOriginalf0ba3803d8e60c3bcf4e550b41c25c90); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf0ba3803d8e60c3bcf4e550b41c25c90)): ?>
<?php $component = $__componentOriginalf0ba3803d8e60c3bcf4e550b41c25c90; ?>
<?php unset($__componentOriginalf0ba3803d8e60c3bcf4e550b41c25c90); ?>
<?php endif; ?><?php /**PATH D:\Nandita Meddina\Sekul\Laravel\laravel-project\resources\views/admin/teachers/index.blade.php ENDPATH**/ ?>