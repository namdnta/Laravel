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
                        <a href="{{ route('admin.teachers.index') }}" class="text-gray-400 hover:text-blue-400">Teachers</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-500 mx-2"></i>
                        <span class="text-gray-300">{{ $teacher->nama ?? $teacher->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Teacher Header -->
    <div class="bg-gradient-to-r from-green-600 to-blue-600 rounded-lg p-6 mb-6">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between">
            <div class="flex items-center space-x-4 mb-4 md:mb-0">
                <div class="w-20 h-20 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <i class="fas fa-chalkboard-teacher text-white text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-white">{{ $teacher->nama ?? $teacher->name }}</h1>
                    <p class="text-green-100 text-lg">{{ $teacher->employee_id ?? $teacher->nip ?? 'Teacher' }}</p>
                    <div class="flex items-center mt-2">
                        <span class="bg-white bg-opacity-20 text-white px-3 py-1 rounded-full text-sm">
                            <i class="fas fa-book mr-2"></i>{{ $teacher->subject->name ?? $teacher->subject->nama ?? 'No Subject' }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.teachers.edit', $teacher->id) }}" 
                   class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-4 py-2 rounded-lg flex items-center transition-all">
                    <i class="fas fa-edit mr-2"></i>Edit Teacher
                </a>
                <a href="{{ route('admin.teachers.index') }}" 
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
                        <i class="fas fa-user mr-3 text-green-400"></i>Personal Information
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Full Name</label>
                            <p class="text-white text-lg">{{ $teacher->nama ?? $teacher->name ?? 'Not provided' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Employee ID</label>
                            <p class="text-white text-lg">{{ $teacher->employee_id ?? $teacher->nip ?? 'Not provided' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Email</label>
                            <p class="text-white">
                                @if($teacher->email)
                                    <a href="mailto:{{ $teacher->email }}" class="text-blue-400 hover:text-blue-300 flex items-center">
                                        <i class="fas fa-envelope mr-2"></i>{{ $teacher->email }}
                                    </a>
                                @else
                                    <span class="text-gray-500">Not provided</span>
                                @endif
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Phone Number</label>
                            <p class="text-white">
                                @if($teacher->phone_number ?? $teacher->phone)
                                    <a href="tel:{{ $teacher->phone_number ?? $teacher->phone }}" class="text-green-400 hover:text-green-300 flex items-center">
                                        <i class="fas fa-phone mr-2"></i>{{ $teacher->phone_number ?? $teacher->phone }}
                                    </a>
                                @else
                                    <span class="text-gray-500">Not provided</span>
                                @endif
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Date of Birth</label>
                            <p class="text-white">
                                @if($teacher->tanggal_lahir ?? $teacher->birth_date)
                                    <span class="flex items-center">
                                        <i class="fas fa-calendar-alt mr-2 text-blue-400"></i>
                                        {{ \Carbon\Carbon::parse($teacher->tanggal_lahir ?? $teacher->birth_date)->format('F j, Y') }}
                                        <span class="text-gray-400 ml-2">({{ \Carbon\Carbon::parse($teacher->tanggal_lahir ?? $teacher->birth_date)->age }} years old)</span>
                                    </span>
                                @else
                                    <span class="text-gray-500">Not provided</span>
                                @endif
                            </p>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-400 mb-2">Address</label>
                            <p class="text-white">
                                @if($teacher->alamat ?? $teacher->address)
                                    <span class="flex items-start">
                                        <i class="fas fa-map-marker-alt mr-2 text-red-400 mt-1"></i>
                                        {{ $teacher->alamat ?? $teacher->address }}
                                    </span>
                                @else
                                    <span class="text-gray-500">Not provided</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Teaching Information -->
            <div class="bg-gray-800 rounded-lg border border-gray-700">
                <div class="p-6 border-b border-gray-700">
                    <h3 class="text-xl font-semibold text-white flex items-center">
                        <i class="fas fa-chalkboard mr-3 text-purple-400"></i>Teaching Information
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Subject</label>
                            @if($teacher->subject)
                                <div class="bg-gray-700 rounded-lg p-4">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h4 class="text-white font-semibold">{{ $teacher->subject->name ?? $teacher->subject->nama }}</h4>
                                            <p class="text-gray-400 text-sm">{{ $teacher->subject->description ?? $teacher->subject->deskripsi ?? 'Academic Subject' }}</p>
                                        </div>
                                        <div class="bg-purple-600 rounded-full p-2">
                                            <i class="fas fa-book text-white"></i>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <p class="text-gray-500 bg-gray-700 rounded-lg p-4">No subject assigned</p>
                            @endif
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Employment Date</label>
                            <p class="text-white bg-gray-700 rounded-lg p-4 flex items-center">
                                <i class="fas fa-clock mr-2 text-green-400"></i>
                                {{ $teacher->created_at->format('F j, Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Contact Information -->
            <div class="bg-gray-800 rounded-lg border border-gray-700">
                <div class="p-6 border-b border-gray-700">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <i class="fas fa-address-card mr-3 text-blue-400"></i>Contact Information
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    @if($teacher->email)
                        <div class="flex items-center text-gray-300">
                            <i class="fas fa-envelope mr-3 text-blue-400"></i>
                            <a href="mailto:{{ $teacher->email }}" class="hover:text-white">{{ $teacher->email }}</a>
                        </div>
                    @endif
                    @if($teacher->phone_number ?? $teacher->phone)
                        <div class="flex items-center text-gray-300">
                            <i class="fas fa-phone mr-3 text-green-400"></i>
                            <a href="tel:{{ $teacher->phone_number ?? $teacher->phone }}" class="hover:text-white">{{ $teacher->phone_number ?? $teacher->phone }}</a>
                        </div>
                    @endif
                    @if($teacher->alamat ?? $teacher->address)
                        <div class="flex items-start text-gray-300">
                            <i class="fas fa-map-marker-alt mr-3 text-red-400 mt-1"></i>
                            <span>{{ Str::limit($teacher->alamat ?? $teacher->address, 50) }}</span>
                        </div>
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
                    <a href="{{ route('admin.teachers.edit', $teacher->id) }}" 
                       class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors">
                        <i class="fas fa-edit mr-3"></i>Edit Teacher
                    </a>
                    <button onclick="printTeacher()" 
                            class="w-full bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors">
                        <i class="fas fa-print mr-3"></i>Print Profile
                    </button>
                    <button onclick="confirmDelete({{ $teacher->id }})" 
                            class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors">
                        <i class="fas fa-trash mr-3"></i>Delete Teacher
                    </button>
                </div>
            </div>

            <!-- Statistics -->
            <div class="bg-gray-800 rounded-lg border border-gray-700">
                <div class="p-6 border-b border-gray-700">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <i class="fas fa-chart-bar mr-3 text-orange-400"></i>Statistics
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">Years of Service</span>
                        <span class="text-white font-semibold">{{ $teacher->created_at->diffInYears() }} years</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">Profile Updated</span>
                        <span class="text-white font-semibold">{{ $teacher->updated_at->diffForHumans() }}</span>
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
                                <p class="text-white text-sm">Teacher registered</p>
                                <p class="text-gray-400 text-xs">{{ $teacher->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        @if($teacher->updated_at != $teacher->created_at)
                            <div class="flex items-center space-x-3">
                                <div class="w-2 h-2 bg-blue-400 rounded-full"></div>
                                <div>
                                    <p class="text-white text-sm">Profile updated</p>
                                    <p class="text-gray-400 text-xs">{{ $teacher->updated_at->diffForHumans() }}</p>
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
            <p class="text-gray-300 mb-6">Are you sure you want to delete this teacher? This action cannot be undone.</p>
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
        function printTeacher() {
            window.print();
        }

        function confirmDelete(teacherId) {
            document.getElementById('deleteForm').action = `{{ url('admin/teachers') }}/${teacherId}`;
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