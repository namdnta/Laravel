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
        <div class="mb-6">
            <nav class="flex mb-4" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 text-sm font-medium">
                    <li class="inline-flex items-center">
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-gray-300 hover:text-blue-400">
                            <i class="fas fa-home me-2"></i>Dashboard
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="<?php echo e(route('admin.classrooms.index')); ?>" class="text-gray-300 hover:text-blue-400">Classrooms</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="text-gray-400">Edit</span>
                        </div>
                    </li>
                </ol>
            </nav>
            <h1 class="text-2xl font-bold text-white"><?php echo e($title ?? 'Edit Classroom'); ?></h1>
        </div>

        <!-- Form Card -->
        <div class="card bg-gray-800 border-gray-700 max-w-2xl">
            <div class="card-header bg-gray-700 border-gray-600">
                <h5 class="card-title text-white mb-0">
                    <i class="fas fa-edit me-2"></i>Edit Classroom Information
                </h5>
            </div>
            <div class="card-body">
                <form action="<?php echo e(route('admin.classrooms.update', $classroom)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>

                    <div class="row g-3">
                        <!-- Classroom Name -->
                        <div class="col-md-6">
                            <label for="classroom_name" class="form-label text-white">Classroom Name *</label>
                            <input type="text" 
                                   class="form-control bg-gray-700 border-gray-600 text-white <?php $__errorArgs = ['classroom_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="classroom_name" 
                                   name="classroom_name" 
                                   value="<?php echo e(old('classroom_name', $classroom->classroom_name)); ?>" 
                                   required>
                            <?php $__errorArgs = ['classroom_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Grade Level -->
                        <div class="col-md-6">
                            <label for="grade_level" class="form-label text-white">Grade Level *</label>
                            <select class="form-select bg-gray-700 border-gray-600 text-white <?php $__errorArgs = ['grade_level'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                    id="grade_level" 
                                    name="grade_level" 
                                    required>
                                <option value="">Select Grade Level</option>
                                <option value="1" <?php echo e(old('grade_level', $classroom->grade_level) == '1' ? 'selected' : ''); ?>>Grade 1</option>
                                <option value="2" <?php echo e(old('grade_level', $classroom->grade_level) == '2' ? 'selected' : ''); ?>>Grade 2</option>
                                <option value="3" <?php echo e(old('grade_level', $classroom->grade_level) == '3' ? 'selected' : ''); ?>>Grade 3</option>
                                <option value="4" <?php echo e(old('grade_level', $classroom->grade_level) == '4' ? 'selected' : ''); ?>>Grade 4</option>
                                <option value="5" <?php echo e(old('grade_level', $classroom->grade_level) == '5' ? 'selected' : ''); ?>>Grade 5</option>
                                <option value="6" <?php echo e(old('grade_level', $classroom->grade_level) == '6' ? 'selected' : ''); ?>>Grade 6</option>
                                <option value="7" <?php echo e(old('grade_level', $classroom->grade_level) == '7' ? 'selected' : ''); ?>>Grade 7</option>
                                <option value="8" <?php echo e(old('grade_level', $classroom->grade_level) == '8' ? 'selected' : ''); ?>>Grade 8</option>
                                <option value="9" <?php echo e(old('grade_level', $classroom->grade_level) == '9' ? 'selected' : ''); ?>>Grade 9</option>
                                <option value="10" <?php echo e(old('grade_level', $classroom->grade_level) == '10' ? 'selected' : ''); ?>>Grade 10</option>
                                <option value="11" <?php echo e(old('grade_level', $classroom->grade_level) == '11' ? 'selected' : ''); ?>>Grade 11</option>
                                <option value="12" <?php echo e(old('grade_level', $classroom->grade_level) == '12' ? 'selected' : ''); ?>>Grade 12</option>
                            </select>
                            <?php $__errorArgs = ['grade_level'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Capacity -->
                        <div class="col-md-6">
                            <label for="capacity" class="form-label text-white">Capacity *</label>
                            <input type="number" 
                                   class="form-control bg-gray-700 border-gray-600 text-white <?php $__errorArgs = ['capacity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="capacity" 
                                   name="capacity" 
                                   value="<?php echo e(old('capacity', $classroom->capacity)); ?>" 
                                   min="1" 
                                   max="50" 
                                   required>
                            <?php $__errorArgs = ['capacity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Location -->
                        <div class="col-md-6">
                            <label for="location" class="form-label text-white">Location</label>
                            <input type="text" 
                                   class="form-control bg-gray-700 border-gray-600 text-white <?php $__errorArgs = ['location'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="location" 
                                   name="location" 
                                   value="<?php echo e(old('location', $classroom->location)); ?>" 
                                   placeholder="e.g., Building A, Floor 2">
                            <?php $__errorArgs = ['location'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Description -->
                        <div class="col-12">
                            <label for="description" class="form-label text-white">Description</label>
                            <textarea class="form-control bg-gray-700 border-gray-600 text-white <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                      id="description" 
                                      name="description" 
                                      rows="3" 
                                      placeholder="Additional notes about this classroom..."><?php echo e(old('description', $classroom->description)); ?></textarea>
                            <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="col-12">
                            <hr class="border-gray-600 my-4">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save me-2"></i>Update Classroom
                                </button>
                                <a href="<?php echo e(route('admin.classrooms.index')); ?>" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>Cancel
                                </a>
                                <a href="<?php echo e(route('admin.classrooms.show', $classroom)); ?>" class="btn btn-outline-info">
                                    <i class="fas fa-eye me-2"></i>View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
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
<?php endif; ?><?php /**PATH D:\Nandita Meddina\Sekul\Laravel\laravel-project\resources\views/admin/classrooms/edit.blade.php ENDPATH**/ ?>