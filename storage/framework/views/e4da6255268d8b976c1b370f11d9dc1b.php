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
            <h1 class="text-3xl font-bold text-white mb-2">Admin Dashboard</h1>
            <p class="text-gray-400">Welcome back! Here's what's happening at your school today.</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Students Card -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg shadow-xl p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium">Total Students</p>
                        <p class="text-3xl font-bold"><?php echo e(\App\Models\Student::count()); ?></p>
                        <p class="text-blue-100 text-xs mt-1">
                            <i class="fas fa-arrow-up mr-1"></i>+12% from last month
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
                        <p class="text-3xl font-bold"><?php echo e(\App\Models\Teacher::count()); ?></p>
                        <p class="text-green-100 text-xs mt-1">
                            <i class="fas fa-arrow-up mr-1"></i>+3% from last month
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
                        <p class="text-purple-100 text-sm font-medium">Total Classrooms</p>
                        <p class="text-3xl font-bold"><?php echo e(\App\Models\Classroom::count()); ?></p>
                        <p class="text-purple-100 text-xs mt-1">
                            <i class="fas fa-minus mr-1"></i>No change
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
                        <p class="text-orange-100 text-sm font-medium">Total Subjects</p>
                        <p class="text-3xl font-bold"><?php echo e(\App\Models\Subject::count()); ?></p>
                        <p class="text-orange-100 text-xs mt-1">
                            <i class="fas fa-arrow-up mr-1"></i>+2 new subjects
                        </p>
                    </div>
                    <div class="bg-orange-500 rounded-full p-3">
                        <i class="fas fa-book text-2xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <!-- Quick Add Forms -->
            <div class="lg:col-span-2">
                <div class="bg-gray-800 rounded-lg shadow-xl p-6">
                    <h2 class="text-xl font-bold text-white mb-6">Quick Actions</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Add Student -->
                        <a href="<?php echo e(route('students.create')); ?>" class="group bg-blue-600 hover:bg-blue-700 rounded-lg p-4 transition-all duration-200 transform hover:scale-105">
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
                        <a href="<?php echo e(route('teachers.create')); ?>" class="group bg-green-600 hover:bg-green-700 rounded-lg p-4 transition-all duration-200 transform hover:scale-105">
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
                        <a href="<?php echo e(route('classrooms.create')); ?>" class="group bg-purple-600 hover:bg-purple-700 rounded-lg p-4 transition-all duration-200 transform hover:scale-105">
                            <div class="flex items-center space-x-3">
                                <div class="bg-purple-500 rounded-lg p-2">
                                    <i class="fas fa-door-open text-white text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="text-white font-semibold">Add Classroom</h3>
                                    <p class="text-purple-100 text-sm">Create new classroom</p>
                                </div>
                            </div>
                        </a>

                        <!-- Add Subject -->
                        <a href="<?php echo e(route('subjects.create')); ?>" class="group bg-orange-600 hover:bg-orange-700 rounded-lg p-4 transition-all duration-200 transform hover:scale-105">
                            <div class="flex items-center space-x-3">
                                <div class="bg-orange-500 rounded-lg p-2">
                                    <i class="fas fa-book-open text-white text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="text-white font-semibold">Add Subject</h3>
                                    <p class="text-orange-100 text-sm">Create new subject</p>
                                </div>
                            </div>
                        </a>

                        <!-- Add Guardian -->
                        <a href="<?php echo e(route('guardians.create')); ?>" class="group bg-indigo-600 hover:bg-indigo-700 rounded-lg p-4 transition-all duration-200 transform hover:scale-105">
                            <div class="flex items-center space-x-3">
                                <div class="bg-indigo-500 rounded-lg p-2">
                                    <i class="fas fa-user-friends text-white text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="text-white font-semibold">Add Guardian</h3>
                                    <p class="text-indigo-100 text-sm">Register new guardian</p>
                                </div>
                            </div>
                        </a>

                        <!-- View All Data -->
                        <div class="bg-gray-700 hover:bg-gray-600 rounded-lg p-4 transition-all duration-200">
                            <div class="flex items-center space-x-3">
                                <div class="bg-gray-600 rounded-lg p-2">
                                    <i class="fas fa-table text-white text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="text-white font-semibold">View All Data</h3>
                                    <div class="flex space-x-2 mt-1">
                                        <a href="<?php echo e(route('students.index')); ?>" class="text-blue-400 text-sm hover:underline">Students</a>
                                        <a href="<?php echo e(route('teachers.index')); ?>" class="text-green-400 text-sm hover:underline">Teachers</a>
                                        <a href="<?php echo e(route('classrooms.index')); ?>" class="text-purple-400 text-sm hover:underline">Classes</a>
                                        <a href="<?php echo e(route('subjects.index')); ?>" class="text-orange-400 text-sm hover:underline">Subjects</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-gray-800 rounded-lg shadow-xl p-6">
                <h2 class="text-xl font-bold text-white mb-6">Recent Activity</h2>
                
                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <div class="bg-blue-600 rounded-full p-2 flex-shrink-0">
                            <i class="fas fa-user-plus text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="text-white text-sm font-medium">New student registered</p>
                            <p class="text-gray-400 text-xs">2 hours ago</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-green-600 rounded-full p-2 flex-shrink-0">
                            <i class="fas fa-chalkboard-teacher text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="text-white text-sm font-medium">Teacher assignment updated</p>
                            <p class="text-gray-400 text-xs">5 hours ago</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-purple-600 rounded-full p-2 flex-shrink-0">
                            <i class="fas fa-school text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="text-white text-sm font-medium">New classroom created</p>
                            <p class="text-gray-400 text-xs">1 day ago</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-orange-600 rounded-full p-2 flex-shrink-0">
                            <i class="fas fa-book text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="text-white text-sm font-medium">Subject schedule updated</p>
                            <p class="text-gray-400 text-xs">2 days ago</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-gray-700">
                    <a href="#" class="text-blue-400 hover:text-blue-300 text-sm font-medium">View all activity →</a>
                </div>
            </div>
        </div>

        <!-- Management Links -->
        <div class="bg-gray-800 rounded-lg shadow-xl p-6">
            <h2 class="text-xl font-bold text-white mb-6">Data Management</h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <a href="<?php echo e(route('students.index')); ?>" class="bg-gray-700 hover:bg-gray-600 rounded-lg p-4 text-center transition-colors duration-200">
                    <i class="fas fa-users text-blue-400 text-2xl mb-2"></i>
                    <h3 class="text-white font-semibold text-sm">Students</h3>
                    <p class="text-gray-400 text-xs"><?php echo e(\App\Models\Student::count()); ?> registered</p>
                </a>

                <a href="<?php echo e(route('teachers.index')); ?>" class="bg-gray-700 hover:bg-gray-600 rounded-lg p-4 text-center transition-colors duration-200">
                    <i class="fas fa-chalkboard-teacher text-green-400 text-2xl mb-2"></i>
                    <h3 class="text-white font-semibold text-sm">Teachers</h3>
                    <p class="text-gray-400 text-xs"><?php echo e(\App\Models\Teacher::count()); ?> active</p>
                </a>

                <a href="<?php echo e(route('classrooms.index')); ?>" class="bg-gray-700 hover:bg-gray-600 rounded-lg p-4 text-center transition-colors duration-200">
                    <i class="fas fa-school text-purple-400 text-2xl mb-2"></i>
                    <h3 class="text-white font-semibold text-sm">Classrooms</h3>
                    <p class="text-gray-400 text-xs"><?php echo e(\App\Models\Classroom::count()); ?> available</p>
                </a>

                <a href="<?php echo e(route('subjects.index')); ?>" class="bg-gray-700 hover:bg-gray-600 rounded-lg p-4 text-center transition-colors duration-200">
                    <i class="fas fa-book text-orange-400 text-2xl mb-2"></i>
                    <h3 class="text-white font-semibold text-sm">Subjects</h3>
                    <p class="text-gray-400 text-xs"><?php echo e(\App\Models\Subject::count()); ?> subjects</p>
                </a>

                <a href="<?php echo e(route('guardians.index')); ?>" class="bg-gray-700 hover:bg-gray-600 rounded-lg p-4 text-center transition-colors duration-200">
                    <i class="fas fa-user-friends text-indigo-400 text-2xl mb-2"></i>
                    <h3 class="text-white font-semibold text-sm">Guardians</h3>
                    <p class="text-gray-400 text-xs"><?php echo e(\App\Models\Guardian::count()); ?> guardians</p>
                </a>
            </div>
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