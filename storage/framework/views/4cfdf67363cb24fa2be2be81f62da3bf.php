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
            <h1 class="text-3xl font-bold text-white mb-2">Students Management</h1>
            <p class="text-gray-400">Kelola data siswa dengan mudah dan efisien</p>
        </div>

        <!-- Success/Error Messages -->
        <?php if(session('success')): ?>
            <div class="bg-green-600 text-white p-4 rounded-lg mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="bg-red-600 text-white p-4 rounded-lg mb-6 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <!-- Students Table Card -->
        <div class="bg-gray-800 rounded-lg shadow-lg border border-gray-700 overflow-hidden">
            <!-- Table Header with Add Button -->
            <div class="flex justify-between items-center p-4 border-b border-gray-700">
                <div>
                    <h2 class="text-xl font-semibold text-white">Data Siswa</h2>
                    <p class="text-sm text-gray-400">Manage student data and information</p>
                </div>
                <div class="flex items-center space-x-3">
                    <!-- Search Box -->
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input type="text" id="table-search-students" 
                               class="block p-2 pl-10 text-sm text-white bg-gray-700 border border-gray-600 rounded-lg w-64 focus:ring-blue-500 focus:border-blue-500 placeholder-gray-400" 
                               placeholder="Search students...">
                    </div>
                    <!-- Add Student Button -->
                    <button onclick="openAddModal(); return false;" type="button" 
                            class="flex items-center justify-center text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 transition-colors duration-200">
                            <svg class="h-3.5 w-3.5 mr-2" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path clip-rule="evenodd" fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" />
                            </svg>
                            Add Student
                        </button>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-300">
                    <thead class="text-xs text-gray-300 uppercase bg-gray-700">
                        <tr>
                            <th scope="col" class="px-4 py-3">ID</th>
                            <th scope="col" class="px-4 py-3 min-w-[200px]">Student Name</th>
                            <th scope="col" class="px-4 py-3 min-w-[120px]">Gender</th>
                            <th scope="col" class="px-4 py-3 min-w-[150px]">Classroom</th>
                            <th scope="col" class="px-4 py-3 min-w-[150px]">Guardian</th>
                            <th scope="col" class="px-4 py-3 min-w-[200px]">Email</th>
                            <th scope="col" class="px-4 py-3 min-w-[100px]">
                                <span class="sr-only">Actions</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-gray-800">
                        <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b border-gray-700 hover:bg-gray-700 transition-colors duration-200">
                                <td class="px-4 py-3 font-medium text-white whitespace-nowrap">
                                    <?php echo e($student->id); ?>

                                </td>
                                <th scope="row" class="px-4 py-3 font-medium text-white whitespace-nowrap">
                                    <div class="flex items-center space-x-3">
                                        <div class="flex-shrink-0">
                                            <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                                                <span class="text-xs font-semibold text-white uppercase">
                                                    <?php echo e(substr($student->nama, 0, 2)); ?>

                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="font-semibold text-white truncate">
                                                <?php echo e($student->nama); ?>

                                            </p>
                                        </div>
                                    </div>
                                </th>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo e($student->jenis_kelamin === 'Laki-laki' ? 'bg-blue-100 text-blue-800' : 'bg-pink-100 text-pink-800'); ?>">
                                        <?php echo e($student->jenis_kelamin); ?>

                                    </span>
                                </td>
                                <td class="px-4 py-3 font-medium text-white whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="inline-flex items-center bg-green-900 text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                            <span class="w-2 h-2 me-1 bg-green-500 rounded-full"></span>
                                            <?php echo e($student->classroom->name ?? 'No Class'); ?>

                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-medium text-white whitespace-nowrap">
                                    <?php echo e($student->guardian->name ?? 'No Guardian'); ?>

                                </td>
                                <td class="px-4 py-3 font-medium text-white whitespace-nowrap">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 text-gray-400 me-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 16">
                                            <path d="m10.036 8.278 9.258-7.79A1.979 1.979 0 0 0 18 0H2A1.987 1.987 0 0 0 .641.541l9.395 7.737Z"/>
                                            <path d="M11.241 9.817c-.36.275-.801.425-1.255.427-.428 0-.845-.138-1.187-.395L0 2.6V14a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V2.5l-8.759 7.317Z"/>
                                        </svg>
                                        <span class="truncate max-w-[150px]"><?php echo e($student->email); ?></span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 flex items-center justify-end space-x-2">
                                    <button onclick="editStudent(<?php echo e($student->id); ?>)" type="button" class="flex items-center justify-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 transition-colors duration-200">
                                        <svg class="w-4 h-4 me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                        Edit
                                    </button>
                                    <button onclick="deleteStudent(<?php echo e($student->id); ?>, '<?php echo e($student->nama); ?>')" type="button" class="flex items-center justify-center px-3 py-2 text-sm font-medium text-center text-white bg-red-600 rounded-lg hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 transition-colors duration-200">
                                        <svg class="w-4 h-4 me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="px-4 py-12 text-center text-gray-400">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-12 h-12 mb-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                        </svg>
                                        <h3 class="mb-2 text-lg font-medium text-white">No students found</h3>
                                        <p class="text-sm text-gray-400">Add your first student to get started with student management</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add/Edit Student Modal -->
    <div id="studentModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="relative w-full max-w-2xl max-h-[90vh] overflow-y-auto">
            <!-- Modal content -->
            <div class="relative bg-gray-800 rounded-lg shadow-xl border border-gray-700">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-6 border-b border-gray-700">
                    <h3 id="modalTitle" class="text-xl font-semibold text-white">
                        Add New Student
                    </h3>
                    <button onclick="closeModal()" type="button" class="text-gray-400 hover:text-white hover:bg-gray-700 rounded-lg text-sm w-8 h-8 inline-flex justify-center items-center transition-colors duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Modal body -->
                <div class="p-6">
                    <form id="studentForm" method="POST">
                        <?php echo csrf_field(); ?>
                        <div id="methodField"></div>
                        <input type="hidden" name="from_dashboard" value="1">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <!-- Name -->
                            <div>
                                <label for="nama" class="block mb-2 text-sm font-medium text-gray-300">
                                    Student Name <span class="text-red-400">*</span>
                                </label>
                                <input type="text" name="nama" id="nama" required
                                    class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 placeholder-gray-400"
                                    placeholder="Enter student full name">
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block mb-2 text-sm font-medium text-gray-300">
                                    Email Address <span class="text-red-400">*</span>
                                </label>
                                <input type="email" name="email" id="email" required
                                    class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 placeholder-gray-400"
                                    placeholder="student@example.com">
                            </div>

                            <!-- Birth Date -->
                            <div>
                                <label for="tanggal_lahir" class="block mb-2 text-sm font-medium text-gray-300">
                                    Birth Date <span class="text-red-400">*</span>
                                </label>
                                <input type="date" name="tanggal_lahir" id="tanggal_lahir" required
                                    class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                            </div>

                            <!-- Gender -->
                            <div>
                                <label for="jenis_kelamin" class="block mb-2 text-sm font-medium text-gray-300">
                                    Gender <span class="text-red-400">*</span>
                                </label>
                                <select name="jenis_kelamin" id="jenis_kelamin" required
                                    class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                    <option value="">Select Gender</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>

                            <!-- Classroom -->
                            <div>
                                <label for="classroom_id" class="block mb-2 text-sm font-medium text-gray-300">
                                    Classroom <span class="text-red-400">*</span>
                                </label>
                                <select name="classroom_id" id="classroom_id" required
                                    class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                    <option value="">Select Classroom</option>
                                    <?php $__currentLoopData = $classrooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classroom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($classroom->id); ?>"><?php echo e($classroom->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <!-- Guardian -->
                            <div>
                                <label for="guardian_id" class="block mb-2 text-sm font-medium text-gray-300">
                                    Guardian
                                </label>
                                <select name="guardian_id" id="guardian_id"
                                    class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                    <option value="">Select Guardian</option>
                                    <?php $__currentLoopData = $guardians; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guardian): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($guardian->id); ?>"><?php echo e($guardian->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="mb-6">
                            <label for="alamat" class="block mb-2 text-sm font-medium text-gray-300">
                                Full Address <span class="text-red-400">*</span>
                            </label>
                            <textarea name="alamat" id="alamat" rows="3" required
                                class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 placeholder-gray-400"
                                placeholder="Enter student's complete address"></textarea>
                        </div>

                        <!-- Buttons -->
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="closeModal()" 
                                    class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-medium transition-colors duration-200">
                                Cancel
                            </button>
                            <button type="submit" 
                                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                                <span id="submitText">Add Student</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="relative w-full max-w-md">
            <div class="relative bg-gray-800 rounded-lg shadow-xl border border-gray-700">
                <button type="button" onclick="closeDeleteModal()" class="absolute top-3 right-3 text-gray-400 hover:text-white hover:bg-gray-700 rounded-lg text-sm w-8 h-8 inline-flex justify-center items-center transition-colors duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
                <div class="p-6 text-center">
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                        <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                    </div>
                    <h3 class="mb-2 text-lg font-medium text-white">Delete Student</h3>
                    <p class="mb-6 text-sm text-gray-400">
                        Are you sure you want to delete <span id="deleteStudentName" class="font-medium text-white"></span>? This action cannot be undone.
                    </p>
                    <div class="flex justify-center space-x-3">
                        <button onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-medium transition-colors duration-200">
                            Cancel
                        </button>
                        <form id="deleteForm" method="POST" class="inline">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors duration-200">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let isEditMode = false;
        let editingStudentId = null;

        function openAddModal() {
            console.log('openAddModal called');
            isEditMode = false;
            editingStudentId = null;
            
            try {
                document.getElementById('modalTitle').textContent = 'Add New Student';
                document.getElementById('submitText').textContent = 'Add Student';
                document.getElementById('studentForm').action = '<?php echo e(route("dashboard.students.store")); ?>';
                document.getElementById('methodField').innerHTML = '';
                document.getElementById('studentForm').reset();
                
                // Show modal
                const modal = document.getElementById('studentModal');
                if (modal) {
                    modal.classList.remove('hidden');
                    document.body.style.overflow = 'hidden';
                    console.log('Modal should be visible now');
                } else {
                    console.error('Modal not found!');
                }
            } catch (error) {
                console.error('Error opening modal:', error);
            }
        }

        function editStudent(studentId) {
            isEditMode = true;
            editingStudentId = studentId;
            document.getElementById('modalTitle').textContent = 'Edit Student';
            document.getElementById('submitText').textContent = 'Update Student';
            document.getElementById('studentForm').action = `/dashboard/students/${studentId}`;
            document.getElementById('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';
            
            // Find the student data from the table row
            const studentRow = event.target.closest('tr');
            if (studentRow) {
                const cells = studentRow.querySelectorAll('td');
                // Extract data from the table row and populate the form
                // This is a simplified approach - in production, you might want to fetch fresh data via AJAX
                const studentData = <?php echo json_encode($students, 15, 512) ?>;
                const student = studentData.find(s => s.id == studentId);
                
                if (student) {
                    document.getElementById('nama').value = student.nama || '';
                    document.getElementById('email').value = student.email || '';
                    document.getElementById('tanggal_lahir').value = student.tanggal_lahir || '';
                    document.getElementById('jenis_kelamin').value = student.jenis_kelamin || '';
                    document.getElementById('classroom_id').value = student.classroom_id || '';
                    document.getElementById('guardian_id').value = student.guardian_id || '';
                    document.getElementById('alamat').value = student.alamat || '';
                }
            }
            
            const modal = document.getElementById('studentModal');
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function deleteStudent(studentId, studentName) {
            document.getElementById('deleteStudentName').textContent = studentName;
            document.getElementById('deleteForm').action = `/dashboard/students/${studentId}`;
            
            const modal = document.getElementById('deleteModal');
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            const modal = document.getElementById('studentModal');
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Close modals when clicking outside
        document.addEventListener('click', function(event) {
            const studentModal = document.getElementById('studentModal');
            const deleteModal = document.getElementById('deleteModal');
            
            if (event.target === studentModal) {
                closeModal();
            }
            if (event.target === deleteModal) {
                closeDeleteModal();
            }
        });

        // Make functions global to ensure they're accessible
        window.openAddModal = openAddModal;
        window.editStudent = editStudent;
        window.deleteStudent = deleteStudent;
        window.closeModal = closeModal;
        window.closeDeleteModal = closeDeleteModal;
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
<?php endif; ?><?php /**PATH D:\Nandita Meddina\Sekul\Laravel\laravel-project\resources\views/admin/students/dashboard.blade.php ENDPATH**/ ?>