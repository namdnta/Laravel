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
        <!-- Main container - lebih lebar lagi -->
        <div class="relative bg-white backdrop-blur-lg bg-opacity-95 overflow-hidden shadow-2xl rounded-3xl border border-gray-100 max-w-[90rem] mx-auto mt-8">
            <div class="px-6 py-12 sm:px-12 sm:py-16">
                <!-- Header -->
                <div class="text-center mb-16 mt-4">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-green-500 to-emerald-600 rounded-full mb-8 shadow-lg">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                        </svg>
                    </div>
                    <h1 class="text-4xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent mb-4">
                        Data Guru
                    </h1>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                        Kelola data guru dan mata pelajaran yang diampu
                    </p>
                </div>

                <!-- Teachers Table - Full Width -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 mb-8 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-full divide-y divide-gray-200">
                            <thead class="bg-gradient-to-r from-indigo-500 to-purple-600">
                                <tr>
                                    <th class="px-6 py-6 text-left text-xs font-medium text-white uppercase tracking-wider w-20">
                                        ID
                                    </th>
                                    <th class="px-8 py-6 text-left text-xs font-medium text-white uppercase tracking-wider w-64">
                                        Nama
                                    </th>
                                    <th class="px-8 py-6 text-left text-xs font-medium text-white uppercase tracking-wider w-32">
                                        Mata Pelajaran
                                    </th>
                                    <th class="px-8 py-6 text-left text-xs font-medium text-white uppercase tracking-wider w-40">
                                        Phone number
                                    </th>
                                    <th class="px-8 py-6 text-left text-xs font-medium text-white uppercase tracking-wider w-80">
                                        Email
                                    </th>
                                    <th class="px-8 py-6 text-left text-xs font-medium text-white uppercase tracking-wider w-64">
                                        Alamat
                                    </th>
                                </tr>
                            </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php $__currentLoopData = $teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-6 text-center">
                                        <div class="text-sm font-bold text-gray-900">
                                            <?php echo e($teacher->id); ?>

                                        </div>
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="text-sm font-medium text-gray-900">
                                            <?php echo e($teacher->nama); ?>

                                        </div>
                                    </td>
                                    <td class="px-8 py-6 text-center">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            <?php echo e($teacher->subject->name ?? 'No Subject'); ?>

                                        </span>
                                    </td>
                                    <td class="px-8 py-6 text-center">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                                            <?php echo e($teacher->phone_number ?? 'N/A'); ?>

                                        </span>
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="text-sm text-gray-900 truncate">
                                            <?php echo e($teacher->email); ?>

                                        </div>
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="text-sm text-gray-900">
                                            <?php echo e($teacher->alamat); ?>

                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<?php endif; ?><?php /**PATH D:\Nandita Meddina\Sekul\Laravel\laravel-project\resources\views/teachers/index.blade.php ENDPATH**/ ?>