<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Personal Information -->
    <div class="space-y-4">
        <h3 class="text-lg font-semibold text-white border-b border-gray-700 pb-2">Personal Information</h3>
        
        <div class="flex items-center space-x-4">
            <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold text-xl">
                <?php echo e(strtoupper(substr($student->nama, 0, 2))); ?>

            </div>
            <div>
                <h4 class="text-xl font-bold text-white"><?php echo e($student->nama); ?></h4>
                <p class="text-gray-400"><?php echo e($student->email); ?></p>
            </div>
        </div>

        <div class="space-y-3">
            <div class="flex justify-between items-center py-2 border-b border-gray-700">
                <span class="text-gray-400 font-medium">Birth Date:</span>
                <span class="text-white"><?php echo e(\Carbon\Carbon::parse($student->tanggal_lahir)->format('d F Y')); ?></span>
            </div>
            
            <div class="flex justify-between items-center py-2 border-b border-gray-700">
                <span class="text-gray-400 font-medium">Age:</span>
                <span class="text-white"><?php echo e(\Carbon\Carbon::parse($student->tanggal_lahir)->age); ?> years old</span>
            </div>
            
            <div class="flex justify-between items-center py-2 border-b border-gray-700">
                <span class="text-gray-400 font-medium">Gender:</span>
                <span class="text-white">
                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium 
                        <?php echo e($student->jenis_kelamin == 'Laki-laki' ? 'bg-blue-100 text-blue-800' : 'bg-pink-100 text-pink-800'); ?>">
                        <?php echo e($student->jenis_kelamin); ?>

                    </span>
                </span>
            </div>
        </div>
    </div>

    <!-- Academic Information -->
    <div class="space-y-4">
        <h3 class="text-lg font-semibold text-white border-b border-gray-700 pb-2">Academic Information</h3>
        
        <div class="space-y-3">
            <div class="flex justify-between items-center py-2 border-b border-gray-700">
                <span class="text-gray-400 font-medium">Classroom:</span>
                <span class="text-white">
                    <?php if($student->classroom): ?>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            <?php echo e($student->classroom->nama_kelas); ?>

                        </span>
                    <?php else: ?>
                        <span class="text-gray-500">Not assigned</span>
                    <?php endif; ?>
                </span>
            </div>
            
            <div class="flex justify-between items-center py-2 border-b border-gray-700">
                <span class="text-gray-400 font-medium">Guardian:</span>
                <span class="text-white">
                    <?php if($student->guardian): ?>
                        <?php echo e($student->guardian->nama); ?>

                    <?php else: ?>
                        <span class="text-gray-500">Not assigned</span>
                    <?php endif; ?>
                </span>
            </div>
            
            <div class="flex justify-between items-center py-2 border-b border-gray-700">
                <span class="text-gray-400 font-medium">Student ID:</span>
                <span class="text-white font-mono">#<?php echo e(str_pad($student->id, 4, '0', STR_PAD_LEFT)); ?></span>
            </div>
        </div>
    </div>
</div>

<!-- Address Section -->
<div class="mt-6">
    <h3 class="text-lg font-semibold text-white border-b border-gray-700 pb-2 mb-4">Address</h3>
    <div class="bg-gray-700 rounded-lg p-4">
        <p class="text-white leading-relaxed"><?php echo e($student->alamat); ?></p>
    </div>
</div>

<!-- Action Buttons -->
<div class="mt-6 flex justify-end space-x-4">
    <button onclick="closeViewModal(); openEditModal(<?php echo e($student->id); ?>, '<?php echo e(addslashes($student->nama)); ?>', '<?php echo e($student->email); ?>', '<?php echo e($student->tanggal_lahir); ?>', '<?php echo e($student->jenis_kelamin); ?>', '<?php echo e(addslashes($student->alamat)); ?>', <?php echo e($student->classroom_id ?? 'null'); ?>, <?php echo e($student->guardian_id ?? 'null'); ?>)" 
        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-500">
        Edit Student
    </button>
</div><?php /**PATH D:\Nandita Meddina\Sekul\Laravel\laravel-project\resources\views/admin/students/show-content.blade.php ENDPATH**/ ?>