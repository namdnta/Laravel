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
                                <span class="text-gray-300">Guardians</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <h1 class="text-3xl font-bold text-white">Guardians Management</h1>
                <p class="text-gray-400 mt-1">Manage all guardians and parent contacts</p>
            </div>
            <div class="flex space-x-3">
                <a href="<?php echo e(route('guardians.create')); ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                    <i class="fas fa-plus mr-2"></i>Add Guardian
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
            <input type="text" placeholder="Search guardians..." 
                   class="bg-gray-800 border border-gray-700 text-white rounded-lg pl-10 pr-4 py-2 w-full md:w-96 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
    </div>

    <!-- Guardians Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <?php $__empty_1 = true; $__currentLoopData = $guardians; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guardian): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-gray-800 rounded-lg p-6 border border-gray-700 hover:border-gray-600 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-orange-600 rounded-full p-3">
                        <i class="fas fa-user-shield text-white text-xl"></i>
                    </div>
                    <div class="flex space-x-2">
                        <a href="<?php echo e(route('guardians.show', $guardian->id)); ?>" 
                           class="text-blue-400 hover:text-blue-300 p-2 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="<?php echo e(route('guardians.edit', $guardian->id)); ?>" 
                           class="text-green-400 hover:text-green-300 p-2 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button onclick="confirmDelete(<?php echo e($guardian->id); ?>)" 
                                class="text-red-400 hover:text-red-300 p-2 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                
                <h3 class="text-xl font-semibold text-white mb-2"><?php echo e($guardian->name); ?></h3>
                
                <div class="space-y-3">
                    <div class="flex items-center text-sm text-gray-300">
                        <i class="fas fa-phone mr-2 text-green-400"></i>
                        <span><?php echo e($guardian->phone ?? 'No phone'); ?></span>
                    </div>
                    
                    <div class="flex items-center text-sm text-gray-300">
                        <i class="fas fa-envelope mr-2 text-blue-400"></i>
                        <span class="truncate"><?php echo e($guardian->email ?? 'No email'); ?></span>
                    </div>
                    
                    <div class="flex items-center text-sm text-gray-300">
                        <i class="fas fa-users mr-2 text-purple-400"></i>
                        <span><?php echo e($guardian->students_count ?? $guardian->students->count()); ?> students</span>
                    </div>
                    
                    <div class="text-xs text-gray-500 pt-2 border-t border-gray-700">
                        Added: <?php echo e($guardian->created_at->format('M j, Y')); ?>

                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-full">
                <div class="bg-gray-800 rounded-lg p-8 text-center border border-gray-700">
                    <i class="fas fa-user-shield text-gray-500 text-4xl mb-4"></i>
                    <h3 class="text-xl font-medium text-gray-300 mb-2">No Guardians Found</h3>
                    <p class="text-gray-500 mb-4">Start by adding guardian information for students.</p>
                    <a href="<?php echo e(route('guardians.create')); ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
                        <i class="fas fa-plus mr-2"></i>Add First Guardian
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if($guardians->hasPages()): ?>
        <div class="mt-8">
            <?php echo e($guardians->links()); ?>

        </div>
    <?php endif; ?>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
            <div class="flex items-center mb-4">
                <i class="fas fa-exclamation-triangle text-red-500 text-2xl mr-3"></i>
                <h3 class="text-lg font-semibold text-white">Confirm Delete</h3>
            </div>
            <p class="text-gray-300 mb-6">Are you sure you want to delete this guardian? This action cannot be undone.</p>
            <div class="flex space-x-3">
                <button onclick="hideDeleteModal()" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
                    Cancel
                </button>
                <form id="deleteForm" method="POST" class="flex-1">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(guardianId) {
            document.getElementById('deleteForm').action = `<?php echo e(url('guardians')); ?>/${guardianId}`;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function hideDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }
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
<?php endif; ?>
<?php /**PATH D:\Nandita Meddina\Sekul\Laravel\laravel-project\resources\views/admin/guardians/index.blade.php ENDPATH**/ ?>