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
                        <a href="{{ route('admin.classrooms.index') }}" class="text-gray-400 hover:text-blue-400">Classrooms</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-500 mx-2"></i>
                        <span class="text-gray-300">{{ $classroom->name ?? $classroom->classroom_name }}</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Classroom Header -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-lg p-6 mb-6">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between">
            <div class="flex items-center space-x-4 mb-4 md:mb-0">
                <div class="w-20 h-20 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <i class="fas fa-door-open text-white text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-white">{{ $classroom->name ?? $classroom->classroom_name }}</h1>
                    <p class="text-indigo-100 text-lg">Grade {{ substr($classroom->name ?? $classroom->classroom_name, 0, 2) }} - PPLG Program</p>
                    <div class="flex items-center mt-2">
                        <span class="bg-white bg-opacity-20 text-white px-3 py-1 rounded-full text-sm">
                            <i class="fas fa-users mr-2"></i>{{ $classroom->students->count() }} Students
                        </span>
                    </div>
                </div>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.classrooms.edit', $classroom->id) }}" 
                   class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-4 py-2 rounded-lg flex items-center transition-all">
                    <i class="fas fa-edit mr-2"></i>Edit Classroom
                </a>
                <a href="{{ route('admin.classrooms.index') }}" 
                   class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-4 py-2 rounded-lg flex items-center transition-all">
                    <i class="fas fa-arrow-left mr-2"></i>Back to List
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Classroom Information -->
            <div class="bg-gray-800 rounded-lg border border-gray-700">
                <div class="p-6 border-b border-gray-700">
                    <h3 class="text-xl font-semibold text-white flex items-center">
                        <i class="fas fa-info-circle mr-3 text-indigo-400"></i>Classroom Information
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Classroom Name</label>
                            <p class="text-white text-lg">{{ $classroom->name ?? $classroom->classroom_name ?? 'Not provided' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Grade Level</label>
                            <p class="text-white text-lg">Grade {{ substr($classroom->name ?? $classroom->classroom_name, 0, 2) }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Program</label>
                            <p class="text-white bg-gray-700 rounded-lg p-4 flex items-center">
                                <i class="fas fa-code mr-2 text-purple-400"></i>
                                PPLG (Pengembangan Perangkat Lunak dan Gim)
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Total Students</label>
                            <p class="text-white bg-gray-700 rounded-lg p-4 flex items-center">
                                <i class="fas fa-users mr-2 text-blue-400"></i>
                                {{ $classroom->students->count() }} Students
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Room Capacity</label>
                            <p class="text-white bg-gray-700 rounded-lg p-4 flex items-center">
                                <i class="fas fa-chair mr-2 text-green-400"></i>
                                {{ $classroom->capacity ?? '30' }} Students
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Created Date</label>
                            <p class="text-white bg-gray-700 rounded-lg p-4 flex items-center">
                                <i class="fas fa-calendar mr-2 text-yellow-400"></i>
                                {{ $classroom->created_at->format('F j, Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Students List -->
            <div class="bg-gray-800 rounded-lg border border-gray-700">
                <div class="p-6 border-b border-gray-700">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-semibold text-white flex items-center">
                            <i class="fas fa-user-graduate mr-3 text-blue-400"></i>Students in this Classroom
                        </h3>
                        <span class="bg-blue-600 text-white px-3 py-1 rounded-full text-sm">
                            {{ $classroom->students->count() }} students
                        </span>
                    </div>
                </div>
                <div class="p-6">
                    @if($classroom->students && $classroom->students->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($classroom->students as $student)
                                <div class="bg-gray-700 rounded-lg p-4 flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-white"></i>
                                        </div>
                                        <div>
                                            <h4 class="text-white font-semibold">{{ $student->nama ?? $student->name }}</h4>
                                            <p class="text-gray-400 text-sm">{{ $student->nis ?? 'No NIS' }}</p>
                                        </div>
                                    </div>
                                    <a href="{{ route('students.show', $student->id) }}" 
                                       class="text-blue-400 hover:text-blue-300 p-2 rounded-lg hover:bg-gray-600">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                        
                        @if($classroom->students->count() > 8)
                            <div class="mt-4 text-center">
                                <a href="{{ route('students.index') }}?classroom={{ $classroom->id }}" 
                                   class="text-blue-400 hover:text-blue-300">
                                    View all {{ $classroom->students->count() }} students →
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-user-slash text-gray-500 text-4xl mb-4"></i>
                            <p class="text-gray-500 mb-4">No students assigned to this classroom</p>
                            <a href="{{ route('students.create') }}" 
                               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
                                <i class="fas fa-user-plus mr-2"></i>Add First Student
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Classroom Statistics -->
            <div class="bg-gray-800 rounded-lg border border-gray-700">
                <div class="p-6 border-b border-gray-700">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <i class="fas fa-chart-bar mr-3 text-orange-400"></i>Statistics
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">Total Students</span>
                        <span class="text-white font-semibold">{{ $classroom->students->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">Capacity</span>
                        <span class="text-white font-semibold">{{ $classroom->capacity ?? '30' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">Occupancy</span>
                        <span class="text-white font-semibold">
                            {{ $classroom->students->count() > 0 ? round(($classroom->students->count() / ($classroom->capacity ?? 30)) * 100) : 0 }}%
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">Available Seats</span>
                        <span class="text-white font-semibold">{{ ($classroom->capacity ?? 30) - $classroom->students->count() }}</span>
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
                    <a href="{{ route('admin.classrooms.edit', $classroom->id) }}" 
                       class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors">
                        <i class="fas fa-edit mr-3"></i>Edit Classroom
                    </a>
                    <a href="{{ route('students.create') }}?classroom={{ $classroom->id }}" 
                       class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors">
                        <i class="fas fa-user-plus mr-3"></i>Add Student
                    </a>
                    <button onclick="printClassroom()" 
                            class="w-full bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors">
                        <i class="fas fa-print mr-3"></i>Print Class List
                    </button>
                </div>
            </div>

            <!-- Classroom Details -->
            <div class="bg-gray-800 rounded-lg border border-gray-700">
                <div class="p-6 border-b border-gray-700">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <i class="fas fa-info mr-3 text-purple-400"></i>Details
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Classroom ID</label>
                        <p class="text-white">#{{ $classroom->id }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Created</label>
                        <p class="text-white">{{ $classroom->created_at->format('M j, Y') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Last Updated</label>
                        <p class="text-white">{{ $classroom->updated_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>

            <!-- Gender Distribution -->
            @php
                $maleCount = $classroom->students->where('jenis_kelamin', 'laki-laki')->count() + 
                           $classroom->students->where('gender', 'male')->count();
                $femaleCount = $classroom->students->where('jenis_kelamin', 'perempuan')->count() + 
                             $classroom->students->where('gender', 'female')->count();
                $total = $maleCount + $femaleCount;
            @endphp
            
            @if($total > 0)
                <div class="bg-gray-800 rounded-lg border border-gray-700">
                    <div class="p-6 border-b border-gray-700">
                        <h3 class="text-lg font-semibold text-white flex items-center">
                            <i class="fas fa-users mr-3 text-pink-400"></i>Gender Distribution
                        </h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400 flex items-center">
                                <i class="fas fa-mars mr-2 text-blue-400"></i>Male
                            </span>
                            <span class="text-white font-semibold">{{ $maleCount }} ({{ $total > 0 ? round(($maleCount / $total) * 100) : 0 }}%)</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400 flex items-center">
                                <i class="fas fa-venus mr-2 text-pink-400"></i>Female
                            </span>
                            <span class="text-white font-semibold">{{ $femaleCount }} ({{ $total > 0 ? round(($femaleCount / $total) * 100) : 0 }}%)</span>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        function printClassroom() {
            window.print();
        }
    </script>
</x-admin.layout>