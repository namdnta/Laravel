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
        <nav class="flex mb-4" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 text-sm">
                <li class="inline-flex items-center">
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-gray-400 hover:text-blue-400">
                        <i class="fas fa-home mr-2"></i>Home
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-500 mx-2"></i>
                        <a href="<?php echo e(route('admin.subjects.index')); ?>" class="text-gray-400 hover:text-blue-400">Subjects</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-500 mx-2"></i>
                        <span class="text-gray-300"><?php echo e($subject->name ?? $subject->nama); ?></span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Subject Header -->
    <div class="bg-gradient-to-r from-purple-600 to-indigo-600 rounded-lg p-6 mb-6">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between">
            <div class="flex items-center space-x-4 mb-4 md:mb-0">
                <div class="w-20 h-20 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <i class="fas fa-book-open text-white text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-white"><?php echo e($subject->name ?? $subject->nama); ?></h1>
                    <p class="text-purple-100 text-lg"><?php echo e($subject->code ?? 'Subject Code'); ?></p>
                    <div class="flex items-center mt-2">
                        <span class="bg-white bg-opacity-20 text-white px-3 py-1 rounded-full text-sm">
                            <i class="fas fa-users mr-2"></i><?php echo e($subject->teachers->count()); ?> Teacher(s)
                        </span>
                    </div>
                </div>
            </div>
            <div class="flex space-x-3">
                <a href="<?php echo e(route('admin.subjects.edit', $subject->id)); ?>" 
                   class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-4 py-2 rounded-lg flex items-center transition-all">
                    <i class="fas fa-edit mr-2"></i>Edit Subject
                </a>
                <a href="<?php echo e(route('admin.subjects.index')); ?>" 
                   class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-4 py-2 rounded-lg flex items-center transition-all">
                    <i class="fas fa-arrow-left mr-2"></i>Back to List
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Subject Information -->
            <div class="bg-gray-800 rounded-lg border border-gray-700">
                <div class="p-6 border-b border-gray-700">
                    <h3 class="text-xl font-semibold text-white flex items-center">
                        <i class="fas fa-info-circle mr-3 text-purple-400"></i>Subject Information
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Subject Name</label>
                            <p class="text-white text-lg"><?php echo e($subject->name ?? $subject->nama ?? 'Not provided'); ?></p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Subject Code</label>
                            <p class="text-white text-lg"><?php echo e($subject->code ?? 'Not provided'); ?></p>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-400 mb-2">Description</label>
                            <div class="text-white bg-gray-700 rounded-lg p-4">
                                <?php if($subject->description ?? $subject->deskripsi): ?>
                                    <p><?php echo e($subject->description ?? $subject->deskripsi); ?></p>
                                <?php else: ?>
                                    <p class="text-gray-500">No description provided</p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Credit Hours</label>
                            <p class="text-white bg-gray-700 rounded-lg p-4 flex items-center">
                                <i class="fas fa-clock mr-2 text-blue-400"></i>
                                <?php echo e($subject->credit_hours ?? $subject->sks ?? '0'); ?> SKS
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Created Date</label>
                            <p class="text-white bg-gray-700 rounded-lg p-4 flex items-center">
                                <i class="fas fa-calendar mr-2 text-green-400"></i>
                                <?php echo e($subject->created_at->format('F j, Y')); ?>

                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Assigned Teachers -->
            <div class="bg-gray-800 rounded-lg border border-gray-700">
                <div class="p-6 border-b border-gray-700">
                    <h3 class="text-xl font-semibold text-white flex items-center">
                        <i class="fas fa-chalkboard-teacher mr-3 text-green-400"></i>Assigned Teachers
                    </h3>
                </div>
                <div class="p-6">
                    <?php if($subject->teachers && $subject->teachers->count() > 0): ?>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <?php $__currentLoopData = $subject->teachers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teacher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="bg-gray-700 rounded-lg p-4 flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-white"></i>
                                        </div>
                                        <div>
                                            <h4 class="text-white font-semibold"><?php echo e($teacher->nama ?? $teacher->name); ?></h4>
                                            <p class="text-gray-400 text-sm"><?php echo e($teacher->employee_id ?? $teacher->nip ?? 'Teacher'); ?></p>
                                        </div>
                                    </div>
                                    <a href="<?php echo e(route('admin.teachers.show', $teacher->id)); ?>" 
                                       class="text-blue-400 hover:text-blue-300 p-2 rounded-lg hover:bg-gray-600">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-8">
                            <i class="fas fa-user-times text-gray-500 text-4xl mb-4"></i>
                            <p class="text-gray-500">No teachers assigned to this subject</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Subject Statistics -->
            <div class="bg-gray-800 rounded-lg border border-gray-700">
                <div class="p-6 border-b border-gray-700">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <i class="fas fa-chart-bar mr-3 text-orange-400"></i>Statistics
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">Total Teachers</span>
                        <span class="text-white font-semibold"><?php echo e($subject->teachers->count()); ?></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">Credit Hours</span>
                        <span class="text-white font-semibold"><?php echo e($subject->credit_hours ?? $subject->sks ?? '0'); ?> SKS</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">Subject Age</span>
                        <span class="text-white font-semibold"><?php echo e($subject->created_at->diffForHumans()); ?></span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-gray-800 rounded-lg border border-gray-700">
                <div class="p-6 border-b border-gray-700">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <i class="fas fa-bolt mr-3 text-yellow-400"></i>Quick Actions
                    </h3>
                </div>
                <div class="p-6 space-y-3">
                    <a href="<?php echo e(route('admin.subjects.edit', $subject->id)); ?>" 
                       class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors">
                        <i class="fas fa-edit mr-3"></i>Edit Subject
                    </a>
                    <button onclick="printSubject()" 
                            class="w-full bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors">
                        <i class="fas fa-print mr-3"></i>Print Details
                    </button>
                    <button onclick="assignTeacher()" 
                            class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors">
                        <i class="fas fa-user-plus mr-3"></i>Assign Teacher
                    </button>
                </div>
            </div>

            <!-- Subject Details -->
            <div class="bg-gray-800 rounded-lg border border-gray-700">
                <div class="p-6 border-b border-gray-700">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <i class="fas fa-info mr-3 text-blue-400"></i>Details
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Subject ID</label>
                        <p class="text-white">#<?php echo e($subject->id); ?></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Created</label>
                        <p class="text-white"><?php echo e($subject->created_at->format('M j, Y')); ?></p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Last Updated</label>
                        <p class="text-white"><?php echo e($subject->updated_at->diffForHumans()); ?></p>
                    </div>
                </div>
            </div>

            <!-- Activity Timeline -->
            <div class="bg-gray-800 rounded-lg border border-gray-700">
                <div class="p-6 border-b border-gray-700">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <i class="fas fa-history mr-3 text-green-400"></i>Recent Activity
                    </h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                            <div>
                                <p class="text-white text-sm">Subject created</p>
                                <p class="text-gray-400 text-xs"><?php echo e($subject->created_at->diffForHumans()); ?></p>
                            </div>
                        </div>
                        <?php if($subject->updated_at != $subject->created_at): ?>
                            <div class="flex items-center space-x-3">
                                <div class="w-2 h-2 bg-blue-400 rounded-full"></div>
                                <div>
                                    <p class="text-white text-sm">Subject updated</p>
                                    <p class="text-gray-400 text-xs"><?php echo e($subject->updated_at->diffForHumans()); ?></p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function printSubject() {
            window.print();
        }

        function assignTeacher() {
            alert('Assign teacher functionality - to be implemented');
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
<?php endif; ?><?php /**PATH D:\Nandita Meddina\Sekul\Laravel\laravel-project\resources\views/admin/subjects/show.blade.php ENDPATH**/ ?>