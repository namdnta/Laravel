<?php if (isset($component)) { $__componentOriginal1f9e5f64f242295036c059d9dc1c375c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1f9e5f64f242295036c059d9dc1c375c = $attributes; } ?>
<?php $component = App\View\Components\Layout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Layout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="relative min-h-screen py-12 px-4">
        <!-- Main container -->
        <div class="relative bg-white backdrop-blur-lg bg-opacity-95 overflow-hidden shadow-2xl rounded-3xl border border-gray-100 max-w-[70rem] mx-auto mt-8">
            <div class="px-6 py-12 sm:px-12 sm:py-16">
                <!-- Header -->
                <div class="text-center mb-16 mt-4">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full mb-8 shadow-lg">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 7v4a1 1 0 001 1h3m10-5h3a1 1 0 011 1v4a1 1 0 01-1 1h-3m-4 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <h1 class="text-4xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent mb-4">
                        Data Subject
                    </h1>
                </div>

                <!-- Classrooms Table -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 mb-8 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-full divide-y divide-gray-200">
                            <thead class="bg-gradient-to-r from-indigo-500 to-purple-600">
                                <tr>
                                    <th class="px-6 py-6 text-left text-xs font-medium text-white uppercase tracking-wider w-20">
                                        ID
                                    </th>
                                    <th class="px-8 py-6 text-left text-xs font-medium text-white uppercase tracking-wider w-64">
                                        Nama Subject
                                    </th>
                                    <th class="px-8 py-6 text-left text-xs font-medium text-white uppercase tracking-wider w-64">
                                        Guru Pengajar
                                    </th>
                                    <th class="px-8 py-6 text-left text-xs font-medium text-white uppercase tracking-wider w-64">
                                        Dibuat
                                    </th>
                                    <th class="px-8 py-6 text-left text-xs font-medium text-white uppercase tracking-wider w-64">
                                        Terakhir Diupdate
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php $__empty_1 = true; $__currentLoopData = $subjects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                                        <td class="px-6 py-6 text-center">
                                            <div class="text-sm font-bold text-gray-900">
                                                <?php echo e($subject->id); ?>

                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="text-sm font-medium text-gray-900">
                                                <?php echo e($subject->name); ?>

                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="text-sm font-medium text-blue-600">
                                                <?php echo e($subject->teacher ? $subject->teacher->nama : 'Belum ada guru'); ?>

                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="text-sm text-gray-600">
                                                <?php echo e($subject->created_at->format('d M Y H:i')); ?>

                                            </div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="text-sm text-gray-600">
                                                <?php echo e($subject->updated_at->format('d M Y H:i')); ?>

                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-6 text-gray-500">
                                            Belum ada data subject.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1f9e5f64f242295036c059d9dc1c375c)): ?>
<?php $attributes = $__attributesOriginal1f9e5f64f242295036c059d9dc1c375c; ?>
<?php unset($__attributesOriginal1f9e5f64f242295036c059d9dc1c375c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1f9e5f64f242295036c059d9dc1c375c)): ?>
<?php $component = $__componentOriginal1f9e5f64f242295036c059d9dc1c375c; ?>
<?php unset($__componentOriginal1f9e5f64f242295036c059d9dc1c375c); ?>
<?php endif; ?>
<?php /**PATH D:\Nandita Meddina\Sekul\Laravel\laravel-project\resources\views/subjects/index.blade.php ENDPATH**/ ?>