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
    <style>
        /* Modal animations */
        .modal-enter {
            animation: modalFadeIn 0.3s ease-out;
        }
        
        .modal-content-enter {
            animation: modalSlideIn 0.3s ease-out;
        }
        
        @keyframes modalFadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        
        @keyframes modalSlideIn {
            from {
                transform: translateY(-20px) scale(0.95);
                opacity: 0;
            }
            to {
                transform: translateY(0) scale(1);
                opacity: 1;
            }
        }
        
        /* Custom scrollbar for modals */
        .modal-scroll::-webkit-scrollbar {
            width: 6px;
        }
        
        .modal-scroll::-webkit-scrollbar-track {
            background: #374151;
        }
        
        .modal-scroll::-webkit-scrollbar-thumb {
            background: #6b7280;
            border-radius: 3px;
        }
        
        .modal-scroll::-webkit-scrollbar-thumb:hover {
            background: #9ca3af;
        }
        
        /* Pulse animation for delete button */
        .pulse-red:hover {
            animation: pulseRed 1s infinite;
        }
        
        @keyframes pulseRed {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7);
            }
            50% {
                box-shadow: 0 0 0 10px rgba(239, 68, 68, 0);
            }
        }
    </style>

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
                                <span class="text-gray-300">Students</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <h1 class="text-3xl font-bold text-white">Students Management</h1>
                <p class="text-gray-400 mt-1">Manage all student data and information</p>
            </div>
            <div class="flex space-x-3">
                <button onclick="openCreateModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                    <i class="fas fa-plus mr-2"></i>Add Student
                </button>
                <button class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center">
                    <i class="fas fa-download mr-2"></i>Export
                </button>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    <?php if(session('success')): ?>
        <div class="bg-green-600 text-white p-4 rounded-lg mb-6 flex items-center">
            <i class="fas fa-check-circle mr-3"></i>
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="bg-red-600 text-white p-4 rounded-lg mb-6 flex items-center">
            <i class="fas fa-exclamation-circle mr-3"></i>
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <!-- Search Bar -->
    <div class="mb-6">
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-search text-gray-400"></i>
            </div>
            <input type="text" id="table-search-students" placeholder="Search students..." 
                   class="bg-gray-800 border border-gray-700 text-white rounded-lg pl-10 pr-4 py-2 w-full md:w-96 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
    </div>

    <!-- Students Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-gray-800 rounded-lg p-6 border border-gray-700 hover:border-gray-600 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-blue-600 rounded-full p-3">
                        <i class="fas fa-user-graduate text-white text-xl"></i>
                    </div>
                    <div class="flex space-x-2">
                        <button onclick="viewStudent(<?php echo e($student->id); ?>)" 
                                class="text-blue-400 hover:text-blue-300 p-2 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button onclick="editStudent(<?php echo e($student->id); ?>)" 
                                class="text-green-400 hover:text-green-300 p-2 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deleteStudent(<?php echo e($student->id); ?>)" 
                                class="text-red-400 hover:text-red-300 p-2 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                
                <h3 class="text-xl font-semibold text-white mb-2"><?php echo e($student->name ?? $student->nama); ?></h3>
                
                <div class="space-y-3">
                    <div class="flex items-center text-sm text-gray-300">
                        <i class="fas fa-id-card mr-2 text-yellow-400"></i>
                        <span><?php echo e($student->nis ?? 'No NIS'); ?></span>
                    </div>
                    
                    <div class="flex items-center text-sm text-gray-300">
                        <i class="fas fa-envelope mr-2 text-blue-400"></i>
                        <span class="truncate"><?php echo e($student->email ?? 'No email'); ?></span>
                    </div>
                    
                    <div class="flex items-center text-sm text-gray-300">
                        <i class="fas fa-door-open mr-2 text-purple-400"></i>
                        <span><?php echo e($student->classroom->name ?? $student->classroom->classroom_name ?? 'No class'); ?></span>
                    </div>
                    
                    <div class="flex items-center text-sm text-gray-300">
                        <i class="fas fa-user-shield mr-2 text-orange-400"></i>
                        <span><?php echo e($student->guardian->name ?? $student->guardian->guardian_name ?? 'No guardian'); ?></span>
                    </div>
                    
                    <div class="text-xs text-gray-500 pt-2 border-t border-gray-700">
                        Joined: <?php echo e($student->created_at->format('M j, Y')); ?>

                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-full">
                <div class="bg-gray-800 rounded-lg p-8 text-center border border-gray-700">
                    <i class="fas fa-user-graduate text-gray-500 text-4xl mb-4"></i>
                    <h3 class="text-xl font-medium text-gray-300 mb-2">No Students Found</h3>
                    <p class="text-gray-500 mb-4">Start by adding your first student to the system.</p>
                    <button onclick="openCreateModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
                        <i class="fas fa-plus mr-2"></i>Add First Student
                    </button>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if($students->hasPages()): ?>
        <div class="mt-8">
            <?php echo e($students->links()); ?>

        </div>
    <?php endif; ?>

    <!-- Create Student Modal -->
    <div id="createModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-gray-800">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-white mb-4">Add New Student</h3>
                <form action="<?php echo e(route('students.store')); ?>" method="POST" class="space-y-4">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Name</label>
                        <input type="text" name="nama" required class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">NIS</label>
                        <input type="text" name="nis" required class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Email</label>
                        <input type="email" name="email" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Birth Date</label>
                        <input type="date" name="tanggal_lahir" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Gender</label>
                        <select name="jenis_kelamin" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Gender</option>
                            <option value="Laki-laki">Male</option>
                            <option value="Perempuan">Female</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Address</label>
                        <textarea name="alamat" required class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500" rows="2"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Classroom</label>
                        <select name="classroom_id" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Classroom</option>
                            <?php $__currentLoopData = $classrooms ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classroom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($classroom->id); ?>"><?php echo e($classroom->name ?? $classroom->classroom_name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Guardian</label>
                        <select name="guardian_id" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Guardian</option>
                            <?php $__currentLoopData = $guardians ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guardian): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($guardian->id); ?>"><?php echo e($guardian->name ?? $guardian->guardian_name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="flex space-x-3 pt-4">
                        <button type="button" onclick="closeCreateModal()" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
                            Cancel
                        </button>
                        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                            Add Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Student Modal -->
    <div id="editModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-10 mx-auto p-5 border w-96 shadow-lg rounded-md bg-gray-800">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-white mb-4">Edit Student</h3>
                <form id="editStudentForm" method="POST" class="space-y-4">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Name</label>
                        <input type="text" name="nama" id="edit_nama" required class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Email</label>
                        <input type="email" name="email" id="edit_email" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Birth Date</label>
                        <input type="date" name="tanggal_lahir" id="edit_tanggal_lahir" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Gender</label>
                        <select name="jenis_kelamin" id="edit_jenis_kelamin" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Gender</option>
                            <option value="Laki-laki">Male</option>
                            <option value="Perempuan">Female</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Address</label>
                        <textarea name="alamat" id="edit_alamat" required class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500" rows="2"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Classroom</label>
                        <select name="classroom_id" id="edit_classroom_id" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Classroom</option>
                            <?php $__currentLoopData = $classrooms ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $classroom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($classroom->id); ?>"><?php echo e($classroom->name ?? $classroom->classroom_name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Guardian</label>
                        <select name="guardian_id" id="edit_guardian_id" class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Select Guardian</option>
                            <?php $__currentLoopData = $guardians ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $guardian): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($guardian->id); ?>"><?php echo e($guardian->name ?? $guardian->guardian_name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="flex space-x-3 pt-4">
                        <button type="button" onclick="closeEditModal()" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
                            Cancel
                        </button>
                        <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                            Update Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Student Modal -->
    <div id="viewModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-gray-800">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-white">Student Details</h3>
                    <button onclick="closeViewModal()" class="text-gray-400 hover:text-gray-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div id="viewStudentContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-75 overflow-y-auto h-full w-full z-50 flex items-center justify-center">
        <div class="relative mx-auto p-8 border w-96 shadow-2xl rounded-lg bg-gray-800 transform transition-all duration-300 scale-95" id="deleteModalContent">
            <div class="text-center">
                <!-- Warning Icon -->
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-100 mb-4">
                    <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                </div>
                
                <!-- Title -->
                <h3 class="text-xl font-semibold text-white mb-2">Delete Student</h3>
                
                <!-- Description -->
                <p class="text-gray-300 mb-6">Are you sure you want to delete this student? This action cannot be undone.</p>
                
                <!-- Student Info -->
                <div class="bg-gray-700 rounded-lg p-4 mb-6 border-l-4 border-red-500">
                    <div class="text-left">
                        <h4 class="text-white font-medium mb-2" id="deleteStudentName">Student Name</h4>
                        <div class="space-y-1 text-sm text-gray-300">
                            <div class="flex items-center">
                                <i class="fas fa-envelope mr-2 text-blue-400 w-4"></i>
                                <span id="deleteStudentEmail">Email</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-door-open mr-2 text-purple-400 w-4"></i>
                                <span id="deleteStudentClass">Classroom</span>
                            </div>
                            <div class="flex items-center">
                                <i class="fas fa-user-shield mr-2 text-orange-400 w-4"></i>
                                <span id="deleteStudentGuardian">Guardian</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Buttons -->
                <div class="flex space-x-3">
                    <button type="button" onclick="closeDeleteModal()" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white px-4 py-3 rounded-lg font-medium transition-all transform hover:scale-105">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </button>
                    <button type="button" onclick="confirmDelete()" class="flex-1 bg-red-600 hover:bg-red-700 text-white px-4 py-3 rounded-lg font-medium transition-all transform hover:scale-105 pulse-red" id="confirmDeleteBtn">
                        <i class="fas fa-trash mr-2"></i>Delete Student
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentStudentToDelete = null;

        // Modal Functions
        function openCreateModal() {
            document.getElementById('createModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeCreateModal() {
            document.getElementById('createModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
            document.querySelector('#createModal form').reset();
        }

        function openEditModal() {
            const modal = document.getElementById('editModal');
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            // Add animation
            setTimeout(() => {
                modal.querySelector('#editModalContent')?.classList.remove('scale-95');
                modal.querySelector('#editModalContent')?.classList.add('scale-100');
            }, 10);
        }

        function closeEditModal() {
            const modal = document.getElementById('editModal');
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
            document.querySelector('#editStudentForm').reset();
        }

        function openViewModal() {
            document.getElementById('viewModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeViewModal() {
            document.getElementById('viewModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function openDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            // Add smooth animation
            setTimeout(() => {
                const content = document.getElementById('deleteModalContent');
                if (content) {
                    content.classList.remove('scale-95');
                    content.classList.add('scale-100');
                }
            }, 10);
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            const content = document.getElementById('deleteModalContent');
            if (content) {
                content.classList.remove('scale-100');
                content.classList.add('scale-95');
            }
            setTimeout(() => {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
                currentStudentToDelete = null;
            }, 200);
        }

        // CRUD Functions
        function viewStudent(id) {
            fetch(`/dashboard/students/${id}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.student) {
                    const student = data.student;
                    const content = `
                        <div class="space-y-4">
                            <div class="text-center pb-4 border-b border-gray-700">
                                <div class="bg-blue-600 rounded-full p-4 inline-block mb-3">
                                    <i class="fas fa-user-graduate text-white text-2xl"></i>
                                </div>
                                <h4 class="text-xl font-semibold text-white">${student.nama || student.name || 'No Name'}</h4>
                            </div>
                            <div class="space-y-3">
                                <div class="flex items-center text-gray-300">
                                    <i class="fas fa-envelope mr-3 text-blue-400 w-5"></i>
                                    <span>${student.email || 'No email'}</span>
                                </div>
                                <div class="flex items-center text-gray-300">
                                    <i class="fas fa-calendar mr-3 text-green-400 w-5"></i>
                                    <span>${student.tanggal_lahir || 'No birth date'}</span>
                                </div>
                                <div class="flex items-center text-gray-300">
                                    <i class="fas fa-venus-mars mr-3 text-pink-400 w-5"></i>
                                    <span>${student.jenis_kelamin || 'Not specified'}</span>
                                </div>
                                <div class="flex items-center text-gray-300">
                                    <i class="fas fa-map-marker-alt mr-3 text-red-400 w-5"></i>
                                    <span>${student.alamat || 'No address'}</span>
                                </div>
                                <div class="flex items-center text-gray-300">
                                    <i class="fas fa-door-open mr-3 text-purple-400 w-5"></i>
                                    <span>${student.classroom?.name || student.classroom?.classroom_name || 'No classroom'}</span>
                                </div>
                                <div class="flex items-center text-gray-300">
                                    <i class="fas fa-user-shield mr-3 text-orange-400 w-5"></i>
                                    <span>${student.guardian?.name || student.guardian?.guardian_name || 'No guardian'}</span>
                                </div>
                            </div>
                        </div>
                    `;
                    document.getElementById('viewStudentContent').innerHTML = content;
                    openViewModal();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to load student details');
            });
        }

        function editStudent(id) {
            console.log('Editing student with ID:', id);
            // Fetch student data
            fetch(`/dashboard/students/${id}/edit`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Student data received:', data);
                if (data.student) {
                    const student = data.student;
                    
                    // Populate the form
                    document.getElementById('edit_nama').value = student.nama || student.name || '';
                    document.getElementById('edit_email').value = student.email || '';
                    document.getElementById('edit_tanggal_lahir').value = student.tanggal_lahir || '';
                    document.getElementById('edit_jenis_kelamin').value = student.jenis_kelamin || '';
                    document.getElementById('edit_alamat').value = student.alamat || '';
                    document.getElementById('edit_classroom_id').value = student.classroom_id || '';
                    document.getElementById('edit_guardian_id').value = student.guardian_id || '';
                    
                    // Set form action
                    document.getElementById('editStudentForm').action = `/dashboard/students/${student.id}`;
                    
                    openEditModal();
                } else {
                    console.error('No student data found in response');
                    alert('No student data found');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to load student data for editing. Check console for details.');
            });
        }

        function deleteStudent(id) {
            // Find student data in the current page
            const studentCards = document.querySelectorAll('.grid > div:not(.col-span-full)');
            let studentData = null;
            
            studentCards.forEach(card => {
                const deleteBtn = card.querySelector(`button[onclick="deleteStudent(${id})"]`);
                if (deleteBtn) {
                    const name = card.querySelector('h3')?.textContent || 'Unknown Student';
                    const email = card.querySelector('.fa-envelope')?.parentElement?.textContent || 'No email';
                    const classroom = card.querySelector('.fa-door-open')?.parentElement?.textContent || 'No classroom';
                    const guardian = card.querySelector('.fa-user-shield')?.parentElement?.textContent || 'No guardian';
                    
                    studentData = { id, name, email, classroom, guardian };
                }
            });
            
            if (studentData) {
                currentStudentToDelete = studentData;
                
                // Populate delete modal
                document.getElementById('deleteStudentName').textContent = studentData.name;
                document.getElementById('deleteStudentEmail').textContent = studentData.email;
                document.getElementById('deleteStudentClass').textContent = studentData.classroom;
                document.getElementById('deleteStudentGuardian').textContent = studentData.guardian;
                
                openDeleteModal();
            }
        }

        function confirmDelete() {
            if (currentStudentToDelete) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/dashboard/students/${currentStudentToDelete.id}`;
                form.innerHTML = `
                    <input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>">
                    <input type="hidden" name="_method" value="DELETE">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Search functionality
        document.getElementById('table-search-students').addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const cards = document.querySelectorAll('.grid > div:not(.col-span-full)');
            
            cards.forEach(card => {
                const studentName = card.querySelector('h3')?.textContent?.toLowerCase() || '';
                const email = card.querySelector('.fa-envelope')?.parentElement?.textContent?.toLowerCase() || '';
                const classroom = card.querySelector('.fa-door-open')?.parentElement?.textContent?.toLowerCase() || '';
                const guardian = card.querySelector('.fa-user-shield')?.parentElement?.textContent?.toLowerCase() || '';
                
                if (studentName.includes(searchValue) || 
                    email.includes(searchValue) || 
                    classroom.includes(searchValue) || 
                    guardian.includes(searchValue)) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });

        // Close modals when clicking outside
        document.addEventListener('click', function(event) {
            const createModal = document.getElementById('createModal');
            const editModal = document.getElementById('editModal');
            const viewModal = document.getElementById('viewModal');
            const deleteModal = document.getElementById('deleteModal');
            
            if (event.target === createModal) {
                closeCreateModal();
            } else if (event.target === editModal) {
                closeEditModal();
            } else if (event.target === viewModal) {
                closeViewModal();
            } else if (event.target === deleteModal) {
                closeDeleteModal();
            }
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
<?php endif; ?><?php /**PATH D:\Nandita Meddina\Sekul\Laravel\laravel-project\resources\views/admin/students/index.blade.php ENDPATH**/ ?>