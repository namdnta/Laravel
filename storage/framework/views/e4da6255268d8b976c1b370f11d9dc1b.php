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
    <div class="p-6">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white mb-2"><?php echo e($title ?? 'Admin Dashboard'); ?></h1>
            <p class="text-gray-400">Welcome back! Here's what's happening at your school today.</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
            <!-- Students Card -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow-xl p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium">Total Students</p>
                        <p class="text-3xl font-bold"><?php echo e($stats['total_students']); ?></p>
                        <p class="text-blue-100 text-xs mt-1">
                            <i class="fas fa-users mr-1"></i>Active
                        </p>
                    </div>
                    <div class="bg-blue-500 rounded-full p-3">
                        <i class="fas fa-user-graduate text-2xl"></i>
                    </div>
                </div>
            </div>

            <!-- Teachers Card -->
            <div class="bg-gradient-to-r from-green-600 to-green-700 rounded-lg shadow-xl p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm font-medium">Total Teachers</p>
                        <p class="text-3xl font-bold"><?php echo e($stats['total_teachers']); ?></p>
                        <p class="text-green-100 text-xs mt-1">
                            <i class="fas fa-chalkboard-teacher mr-1"></i>Active
                        </p>
                    </div>
                    <div class="bg-green-500 rounded-full p-3">
                        <i class="fas fa-chalkboard-teacher text-2xl"></i>
                    </div>
                </div>
            </div>

            <!-- Classrooms Card -->
            <div class="bg-gradient-to-r from-purple-600 to-purple-700 rounded-lg shadow-xl p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm font-medium">Classrooms</p>
                        <p class="text-3xl font-bold"><?php echo e($stats['total_classrooms']); ?></p>
                        <p class="text-purple-100 text-xs mt-1">
                            <i class="fas fa-door-open mr-1"></i>Available
                        </p>
                    </div>
                    <div class="bg-purple-500 rounded-full p-3">
                        <i class="fas fa-school text-2xl"></i>
                    </div>
                </div>
            </div>

            <!-- Subjects Card -->
            <div class="bg-gradient-to-r from-orange-600 to-orange-700 rounded-lg shadow-xl p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm font-medium">Subjects</p>
                        <p class="text-3xl font-bold"><?php echo e($stats['total_subjects']); ?></p>
                        <p class="text-orange-100 text-xs mt-1">
                            <i class="fas fa-book-open mr-1"></i>Available
                        </p>
                    </div>
                    <div class="bg-orange-500 rounded-full p-3">
                        <i class="fas fa-book text-2xl"></i>
                    </div>
                </div>
            </div>

            <!-- Guardians Card -->
            <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 rounded-lg shadow-xl p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-indigo-100 text-sm font-medium">Guardians</p>
                        <p class="text-3xl font-bold"><?php echo e($stats['total_guardians']); ?></p>
                        <p class="text-indigo-100 text-xs mt-1">
                            <i class="fas fa-user-friends mr-1"></i>Registered
                        </p>
                    </div>
                    <div class="bg-indigo-500 rounded-full p-3">
                        <i class="fas fa-user-friends text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Quick Add Actions -->
            <div class="bg-gray-800 rounded-lg shadow-xl p-6">
                <h2 class="text-xl font-bold text-white mb-6">Quick Actions</h2>
                
                <div class="grid grid-cols-1 gap-4">
                    <!-- Add Student -->
                    <a href="<?php echo e(route('dashboard.students.create')); ?>" class="group bg-blue-600 hover:bg-blue-700 rounded-lg p-4 transition-all duration-200 transform hover:scale-105">
                        <div class="flex items-center space-x-3">
                            <div class="bg-blue-500 rounded-lg p-2">
                                <i class="fas fa-user-plus text-white text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-white font-semibold">Add Student</h3>
                                <p class="text-blue-100 text-sm">Register new student</p>
                            </div>
                        </div>
                    </a>

                    <!-- Add Teacher -->
                    <a href="<?php echo e(route('admin.teachers.create')); ?>" class="group bg-green-600 hover:bg-green-700 rounded-lg p-4 transition-all duration-200 transform hover:scale-105">
                        <div class="flex items-center space-x-3">
                            <div class="bg-green-500 rounded-lg p-2">
                                <i class="fas fa-user-tie text-white text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-white font-semibold">Add Teacher</h3>
                                <p class="text-green-100 text-sm">Add new teacher</p>
                            </div>
                        </div>
                    </a>

                    <!-- Add Classroom -->
                    <a href="<?php echo e(route('admin.classrooms.create')); ?>" class="group bg-purple-600 hover:bg-purple-700 rounded-lg p-4 transition-all duration-200 transform hover:scale-105">
                        <div class="flex items-center space-x-3">
                            <div class="bg-purple-500 rounded-lg p-2">
                                <i class="fas fa-plus text-white text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-white font-semibold">Add Classroom</h3>
                                <p class="text-purple-100 text-sm">Create new classroom</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="bg-gray-800 rounded-lg shadow-xl p-6">
                <h2 class="text-xl font-bold text-white mb-6">Recent Students</h2>
                
                <div class="space-y-3">
                    <?php $__empty_1 = true; $__currentLoopData = $stats['recent_students']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex items-center justify-between bg-gray-700 rounded-lg p-3">
                        <div class="flex items-center space-x-3">
                            <div class="bg-blue-600 rounded-full w-8 h-8 flex items-center justify-center">
                                <i class="fas fa-user text-white text-sm"></i>
                            </div>
                            <div>
                                <p class="text-white font-medium"><?php echo e($student->nama); ?></p>
                                <p class="text-gray-400 text-xs"><?php echo e($student->classroom->classroom_name ?? 'No classroom'); ?></p>
                            </div>
                        </div>
                        <span class="text-gray-400 text-xs"><?php echo e($student->created_at->diffForHumans()); ?></span>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-gray-400 text-center py-4">No recent students</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Management Links -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <a href="<?php echo e(route('dashboard.students.index')); ?>" class="bg-gray-800 hover:bg-gray-700 rounded-lg p-4 text-center transition-colors">
                <i class="fas fa-user-graduate text-blue-500 text-2xl mb-2"></i>
                <h3 class="text-white font-semibold">Manage Students</h3>
                <p class="text-gray-400 text-sm">View all students</p>
            </a>
            
            <a href="<?php echo e(route('admin.teachers.index')); ?>" class="bg-gray-800 hover:bg-gray-700 rounded-lg p-4 text-center transition-colors">
                <i class="fas fa-chalkboard-teacher text-green-500 text-2xl mb-2"></i>
                <h3 class="text-white font-semibold">Manage Teachers</h3>
                <p class="text-gray-400 text-sm">View all teachers</p>
            </a>
            
            <a href="<?php echo e(route('admin.classrooms.index')); ?>" class="bg-gray-800 hover:bg-gray-700 rounded-lg p-4 text-center transition-colors">
                <i class="fas fa-door-open text-purple-500 text-2xl mb-2"></i>
                <h3 class="text-white font-semibold">Manage Classrooms</h3>
                <p class="text-gray-400 text-sm">View all classrooms</p>
            </a>
            
            <a href="<?php echo e(route('admin.subjects.index')); ?>" class="bg-gray-800 hover:bg-gray-700 rounded-lg p-4 text-center transition-colors">
                <i class="fas fa-book-open text-orange-500 text-2xl mb-2"></i>
                <h3 class="text-white font-semibold">Manage Subjects</h3>
                <p class="text-gray-400 text-sm">View all subjects</p>
            </a>
            
            <a href="<?php echo e(route('admin.guardians.index')); ?>" class="bg-gray-800 hover:bg-gray-700 rounded-lg p-4 text-center transition-colors">
                <i class="fas fa-user-friends text-indigo-500 text-2xl mb-2"></i>
                <h3 class="text-white font-semibold">Manage Guardians</h3>
                <p class="text-gray-400 text-sm">View all guardians</p>
            </a>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf0ba3803d8e60c3bcf4e550b41c25c90)): ?>
<?php $attributes = $__attributesOriginalf0ba3803d8e60c3bcf4e550b41c25c90; ?>
<?php unset($__attributesOriginalf0ba3803d8e60c3bcf4e550b41c25c90); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf0ba3803d8e60c3bcf4e550b41c25c90)): ?>
<?php $component = $__componentOriginalf0ba3803d8e60c3bcf4e550b41c25c90; ?>
<?php unset($__componentOriginalf0ba3803d8e60c3bcf4e550b41c25c90); ?>
<?php endif; ?><?php /**PATH D:\Nandita Meddina\Sekul\Laravel\laravel-project\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>