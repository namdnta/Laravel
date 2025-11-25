<x-admin.layout>
    <div class="mb-6">
        <nav class="flex mb-4" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 text-sm">
                <li class="inline-flex items-center">
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-400 hover:text-blue-400">
                        <i class="fas fa-home mr-2"></i>Home
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-500 mx-2"></i>
                        <a href="{{ route('students.index') }}" class="text-gray-400 hover:text-blue-400">Students</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-500 mx-2"></i>
                        <span class="text-gray-300">{{ $student->nama ?? $student->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Student Header -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg p-6 mb-6">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between">
            <div class="flex items-center space-x-4 mb-4 md:mb-0">
                <div class="w-20 h-20 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <i class="fas fa-user-graduate text-white text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-white">{{ $student->nama ?? $student->name }}</h1>
                    <p class="text-blue-100 text-lg">{{ $student->nis ?? 'No NIS' }}</p>
                    <div class="flex items-center mt-2">
                        <span class="bg-white bg-opacity-20 text-white px-3 py-1 rounded-full text-sm">
                            <i class="fas fa-door-open mr-2"></i>{{ $student->classroom->name ?? $student->classroom->classroom_name ?? 'No Class' }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('students.edit', $student->id) }}" 
                   class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-4 py-2 rounded-lg flex items-center transition-all">
                    <i class="fas fa-edit mr-2"></i>Edit Student
                </a>
                <a href="{{ route('students.index') }}" 
                   class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-4 py-2 rounded-lg flex items-center transition-all">
                    <i class="fas fa-arrow-left mr-2"></i>Back to List
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Personal Information -->
            <div class="bg-gray-800 rounded-lg border border-gray-700">
                <div class="p-6 border-b border-gray-700">
                    <h3 class="text-xl font-semibold text-white flex items-center">
                        <i class="fas fa-user mr-3 text-blue-400"></i>Personal Information
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Full Name</label>
                            <p class="text-white text-lg">{{ $student->nama ?? $student->name ?? 'Not provided' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Student ID (NIS)</label>
                            <p class="text-white text-lg">{{ $student->nis ?? 'Not provided' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Email</label>
                            <p class="text-white">
                                @if($student->email)
                                    <a href="mailto:{{ $student->email }}" class="text-blue-400 hover:text-blue-300 flex items-center">
                                        <i class="fas fa-envelope mr-2"></i>{{ $student->email }}
                                    </a>
                                @else
                                    <span class="text-gray-500">Not provided</span>
                                @endif
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Gender</label>
                            <p class="text-white">
                                @if($student->jenis_kelamin ?? $student->gender)
                                    <span class="flex items-center">
                                        <i class="fas fa-{{ ($student->jenis_kelamin ?? $student->gender) === 'laki-laki' || ($student->jenis_kelamin ?? $student->gender) === 'male' ? 'mars' : 'venus' }} mr-2 text-{{ ($student->jenis_kelamin ?? $student->gender) === 'laki-laki' || ($student->jenis_kelamin ?? $student->gender) === 'male' ? 'blue' : 'pink' }}-400"></i>
                                        {{ ucfirst($student->jenis_kelamin ?? $student->gender) }}
                                    </span>
                                @else
                                    <span class="text-gray-500">Not provided</span>
                                @endif
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Date of Birth</label>
                            <p class="text-white">
                                @if($student->tanggal_lahir ?? $student->birth_date)
                                    <span class="flex items-center">
                                        <i class="fas fa-calendar-alt mr-2 text-green-400"></i>
                                        {{ \Carbon\Carbon::parse($student->tanggal_lahir ?? $student->birth_date)->format('F j, Y') }}
                                        <span class="text-gray-400 ml-2">({{ \Carbon\Carbon::parse($student->tanggal_lahir ?? $student->birth_date)->age }} years old)</span>
                                    </span>
                                @else
                                    <span class="text-gray-500">Not provided</span>
                                @endif
                            </p>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-400 mb-2">Address</label>
                            <p class="text-white">
                                @if($student->alamat ?? $student->address)
                                    <span class="flex items-start">
                                        <i class="fas fa-map-marker-alt mr-2 text-red-400 mt-1"></i>
                                        {{ $student->alamat ?? $student->address }}
                                    </span>
                                @else
                                    <span class="text-gray-500">Not provided</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Academic Information -->
            <div class="bg-gray-800 rounded-lg border border-gray-700">
                <div class="p-6 border-b border-gray-700">
                    <h3 class="text-xl font-semibold text-white flex items-center">
                        <i class="fas fa-graduation-cap mr-3 text-purple-400"></i>Academic Information
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Classroom</label>
                            @if($student->classroom)
                                <div class="bg-gray-700 rounded-lg p-4">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="text-white font-semibold">{{ $student->classroom->name ?? $student->classroom->classroom_name }}</h4>
                                            <p class="text-gray-400 text-sm">Grade {{ substr($student->classroom->name ?? $student->classroom->classroom_name, 0, 2) }}</p>
                                        </div>
                                        <div class="bg-purple-600 rounded-full p-2">
                                            <i class="fas fa-door-open text-white"></i>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <p class="text-gray-500 bg-gray-700 rounded-lg p-4">No classroom assigned</p>
                            @endif
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Enrollment Date</label>
                            <p class="text-white bg-gray-700 rounded-lg p-4 flex items-center">
                                <i class="fas fa-clock mr-2 text-blue-400"></i>
                                {{ $student->created_at->format('F j, Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Guardian Information -->
            <div class="bg-gray-800 rounded-lg border border-gray-700">
                <div class="p-6 border-b border-gray-700">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <i class="fas fa-user-shield mr-3 text-orange-400"></i>Guardian Information
                    </h3>
                </div>
                <div class="p-6">
                    @if($student->guardian)
                        <div class="space-y-4">
                            <div>
                                <h4 class="text-white font-semibold">{{ $student->guardian->name ?? $student->guardian->guardian_name }}</h4>
                                <p class="text-gray-400 text-sm">{{ $student->guardian->relationship ?? 'Guardian' }}</p>
                            </div>
                            @if($student->guardian->phone ?? $student->guardian->phone_number)
                                <div class="flex items-center text-gray-300">
                                    <i class="fas fa-phone mr-2 text-green-400"></i>
                                    <a href="tel:{{ $student->guardian->phone ?? $student->guardian->phone_number }}" class="hover:text-white">
                                        {{ $student->guardian->phone ?? $student->guardian->phone_number }}
                                    </a>
                                </div>
                            @endif
                            @if($student->guardian->email)
                                <div class="flex items-center text-gray-300">
                                    <i class="fas fa-envelope mr-2 text-blue-400"></i>
                                    <a href="mailto:{{ $student->guardian->email }}" class="hover:text-white">
                                        {{ $student->guardian->email }}
                                    </a>
                                </div>
                            @endif
                        </div>
                    @else
                        <p class="text-gray-500">No guardian information available</p>
                    @endif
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
                    <a href="{{ route('students.edit', $student->id) }}" 
                       class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors">
                        <i class="fas fa-edit mr-3"></i>Edit Student
                    </a>
                    <button onclick="printStudent()" 
                            class="w-full bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors">
                        <i class="fas fa-print mr-3"></i>Print Profile
                    </button>
                    <button onclick="confirmDelete({{ $student->id }})" 
                            class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors">
                        <i class="fas fa-trash mr-3"></i>Delete Student
                    </button>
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
                                <p class="text-white text-sm">Student enrolled</p>
                                <p class="text-gray-400 text-xs">{{ $student->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        @if($student->updated_at != $student->created_at)
                            <div class="flex items-center space-x-3">
                                <div class="w-2 h-2 bg-blue-400 rounded-full"></div>
                                <div>
                                    <p class="text-white text-sm">Profile updated</p>
                                    <p class="text-gray-400 text-xs">{{ $student->updated_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
            <div class="flex items-center mb-4">
                <i class="fas fa-exclamation-triangle text-red-500 text-2xl mr-3"></i>
                <h3 class="text-lg font-semibold text-white">Confirm Delete</h3>
            </div>
            <p class="text-gray-300 mb-6">Are you sure you want to delete this student? This action cannot be undone.</p>
            <div class="flex space-x-3">
                <button onclick="hideDeleteModal()" class="flex-1 bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg">
                    Cancel
                </button>
                <form id="deleteForm" method="POST" class="flex-1">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function printStudent() {
            window.print();
        }

        function confirmDelete(studentId) {
            document.getElementById('deleteForm').action = `{{ url('students') }}/${studentId}`;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function hideDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        // Close modal when clicking outside
        document.addEventListener('click', function(event) {
            const modal = document.getElementById('deleteModal');
            if (event.target === modal) {
                hideDeleteModal();
            }
        });
    </script>
</x-admin.layout>