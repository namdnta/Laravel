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
                        <a href="{{ route('admin.guardians.index') }}" class="text-gray-400 hover:text-blue-400">Guardians</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-500 mx-2"></i>
                        <span class="text-gray-300">{{ $guardian->nama ?? $guardian->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>
    </div>

    <!-- Guardian Header -->
    <div class="bg-gradient-to-r from-green-600 to-teal-600 rounded-lg p-6 mb-6">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between">
            <div class="flex items-center space-x-4 mb-4 md:mb-0">
                <div class="w-20 h-20 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <i class="fas fa-shield-alt text-white text-2xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold text-white">{{ $guardian->nama ?? $guardian->name }}</h1>
                    <p class="text-green-100 text-lg">Guardian / Parent</p>
                    <div class="flex items-center mt-2">
                        <span class="bg-white bg-opacity-20 text-white px-3 py-1 rounded-full text-sm">
                            <i class="fas fa-users mr-2"></i>{{ $guardian->students->count() }} Child{{ $guardian->students->count() !== 1 ? 'ren' : '' }}
                        </span>
                    </div>
                </div>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.guardians.edit', $guardian->id) }}" 
                   class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-4 py-2 rounded-lg flex items-center transition-all">
                    <i class="fas fa-edit mr-2"></i>Edit Guardian
                </a>
                <a href="{{ route('admin.guardians.index') }}" 
                   class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-4 py-2 rounded-lg flex items-center transition-all">
                    <i class="fas fa-arrow-left mr-2"></i>Back to List
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Guardian Information -->
            <div class="bg-gray-800 rounded-lg border border-gray-700">
                <div class="p-6 border-b border-gray-700">
                    <h3 class="text-xl font-semibold text-white flex items-center">
                        <i class="fas fa-user-shield mr-3 text-green-400"></i>Guardian Information
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Full Name</label>
                            <p class="text-white text-lg">{{ $guardian->nama ?? $guardian->name ?? 'Not provided' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Relationship</label>
                            <p class="text-white text-lg">{{ $guardian->hubungan ?? $guardian->relationship ?? 'Parent/Guardian' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Gender</label>
                            <p class="text-white bg-gray-700 rounded-lg p-4 flex items-center">
                                @php
                                    $gender = $guardian->jenis_kelamin ?? $guardian->gender ?? 'not specified';
                                    $genderDisplay = '';
                                    $genderIcon = 'fas fa-user';
                                    $genderColor = 'gray';
                                    
                                    if (in_array(strtolower($gender), ['laki-laki', 'male', 'l', 'm'])) {
                                        $genderDisplay = 'Male';
                                        $genderIcon = 'fas fa-mars';
                                        $genderColor = 'blue';
                                    } elseif (in_array(strtolower($gender), ['perempuan', 'female', 'p', 'f'])) {
                                        $genderDisplay = 'Female';
                                        $genderIcon = 'fas fa-venus';
                                        $genderColor = 'pink';
                                    } else {
                                        $genderDisplay = 'Not specified';
                                    }
                                @endphp
                                <i class="{{ $genderIcon }} mr-2 text-{{ $genderColor }}-400"></i>
                                {{ $genderDisplay }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Age</label>
                            <p class="text-white bg-gray-700 rounded-lg p-4 flex items-center">
                                <i class="fas fa-birthday-cake mr-2 text-yellow-400"></i>
                                @if($guardian->tanggal_lahir ?? $guardian->birth_date)
                                    {{ \Carbon\Carbon::parse($guardian->tanggal_lahir ?? $guardian->birth_date)->age }} years old
                                @else
                                    Not provided
                                @endif
                            </p>
                        </div>
                        @if($guardian->tanggal_lahir ?? $guardian->birth_date)
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Date of Birth</label>
                                <p class="text-white bg-gray-700 rounded-lg p-4 flex items-center">
                                    <i class="fas fa-calendar-alt mr-2 text-purple-400"></i>
                                    {{ \Carbon\Carbon::parse($guardian->tanggal_lahir ?? $guardian->birth_date)->format('F j, Y') }}
                                </p>
                            </div>
                        @endif
                        <div>
                            <label class="block text-sm font-medium text-gray-400 mb-2">Joined Date</label>
                            <p class="text-white bg-gray-700 rounded-lg p-4 flex items-center">
                                <i class="fas fa-calendar-plus mr-2 text-green-400"></i>
                                {{ $guardian->created_at->format('F j, Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="bg-gray-800 rounded-lg border border-gray-700">
                <div class="p-6 border-b border-gray-700">
                    <h3 class="text-xl font-semibold text-white flex items-center">
                        <i class="fas fa-address-book mr-3 text-blue-400"></i>Contact Information
                    </h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if($guardian->telepon ?? $guardian->phone ?? $guardian->no_telepon)
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Phone Number</label>
                                <p class="text-white bg-gray-700 rounded-lg p-4 flex items-center justify-between">
                                    <span class="flex items-center">
                                        <i class="fas fa-phone mr-2 text-green-400"></i>
                                        {{ $guardian->telepon ?? $guardian->phone ?? $guardian->no_telepon }}
                                    </span>
                                    <a href="tel:{{ $guardian->telepon ?? $guardian->phone ?? $guardian->no_telepon }}" 
                                       class="text-green-400 hover:text-green-300">
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                </p>
                            </div>
                        @endif
                        @if($guardian->email)
                            <div>
                                <label class="block text-sm font-medium text-gray-400 mb-2">Email Address</label>
                                <p class="text-white bg-gray-700 rounded-lg p-4 flex items-center justify-between">
                                    <span class="flex items-center">
                                        <i class="fas fa-envelope mr-2 text-blue-400"></i>
                                        {{ $guardian->email }}
                                    </span>
                                    <a href="mailto:{{ $guardian->email }}" 
                                       class="text-blue-400 hover:text-blue-300">
                                        <i class="fas fa-external-link-alt"></i>
                                    </a>
                                </p>
                            </div>
                        @endif
                        @if($guardian->alamat ?? $guardian->address)
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-400 mb-2">Address</label>
                                <p class="text-white bg-gray-700 rounded-lg p-4 flex items-start">
                                    <i class="fas fa-map-marker-alt mr-2 text-red-400 mt-1"></i>
                                    <span>{{ $guardian->alamat ?? $guardian->address }}</span>
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Children List -->
            <div class="bg-gray-800 rounded-lg border border-gray-700">
                <div class="p-6 border-b border-gray-700">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-semibold text-white flex items-center">
                            <i class="fas fa-heart mr-3 text-red-400"></i>Children
                        </h3>
                        <span class="bg-red-600 text-white px-3 py-1 rounded-full text-sm">
                            {{ $guardian->students->count() }} child{{ $guardian->students->count() !== 1 ? 'ren' : '' }}
                        </span>
                    </div>
                </div>
                <div class="p-6">
                    @if($guardian->students && $guardian->students->count() > 0)
                        <div class="space-y-4">
                            @foreach($guardian->students as $student)
                                <div class="bg-gray-700 rounded-lg p-4 flex items-center justify-between">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user-graduate text-white"></i>
                                        </div>
                                        <div>
                                            <h4 class="text-white font-semibold">{{ $student->nama ?? $student->name }}</h4>
                                            <p class="text-gray-400 text-sm">{{ $student->nis ?? 'No NIS' }}</p>
                                            <p class="text-gray-400 text-sm">
                                                @if($student->classroom)
                                                    <i class="fas fa-door-open mr-1"></i>{{ $student->classroom->name ?? $student->classroom->classroom_name }}
                                                @else
                                                    <i class="fas fa-exclamation-triangle mr-1 text-yellow-400"></i>No classroom assigned
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                    <a href="{{ route('students.show', $student->id) }}" 
                                       class="text-blue-400 hover:text-blue-300 p-2 rounded-lg hover:bg-gray-600">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-user-slash text-gray-500 text-4xl mb-4"></i>
                            <p class="text-gray-500 mb-4">No children assigned to this guardian</p>
                            <a href="{{ route('students.create') }}?guardian={{ $guardian->id }}" 
                               class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
                                <i class="fas fa-user-plus mr-2"></i>Add Child
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Guardian Summary -->
            <div class="bg-gray-800 rounded-lg border border-gray-700">
                <div class="p-6 border-b border-gray-700">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <i class="fas fa-chart-pie mr-3 text-orange-400"></i>Summary
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">Total Children</span>
                        <span class="text-white font-semibold">{{ $guardian->students->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400">Guardian ID</span>
                        <span class="text-white font-semibold">#{{ $guardian->id }}</span>
                    </div>
                    @if($guardian->students->count() > 0)
                        @php
                            $classrooms = $guardian->students->pluck('classroom.name')->filter()->unique();
                        @endphp
                        <div class="flex justify-between items-center">
                            <span class="text-gray-400">Classrooms</span>
                            <span class="text-white font-semibold">{{ $classrooms->count() }}</span>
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
                    <a href="{{ route('admin.guardians.edit', $guardian->id) }}" 
                       class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors">
                        <i class="fas fa-edit mr-3"></i>Edit Guardian
                    </a>
                    @if($guardian->telepon ?? $guardian->phone ?? $guardian->no_telepon)
                        <a href="tel:{{ $guardian->telepon ?? $guardian->phone ?? $guardian->no_telepon }}" 
                           class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors">
                            <i class="fas fa-phone mr-3"></i>Call Guardian
                        </a>
                    @endif
                    @if($guardian->email)
                        <a href="mailto:{{ $guardian->email }}" 
                           class="w-full bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors">
                            <i class="fas fa-envelope mr-3"></i>Send Email
                        </a>
                    @endif
                    <a href="{{ route('students.create') }}?guardian={{ $guardian->id }}" 
                       class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg flex items-center transition-colors">
                        <i class="fas fa-user-plus mr-3"></i>Add Child
                    </a>
                </div>
            </div>

            <!-- Guardian Details -->
            <div class="bg-gray-800 rounded-lg border border-gray-700">
                <div class="p-6 border-b border-gray-700">
                    <h3 class="text-lg font-semibold text-white flex items-center">
                        <i class="fas fa-info mr-3 text-purple-400"></i>Details
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Guardian ID</label>
                        <p class="text-white">#{{ $guardian->id }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Registered</label>
                        <p class="text-white">{{ $guardian->created_at->format('M j, Y') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1">Last Updated</label>
                        <p class="text-white">{{ $guardian->updated_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>

            @if($guardian->students->count() > 0)
                <!-- Children's Classrooms -->
                @php
                    $classroomStats = $guardian->students->groupBy(function($student) {
                        return $student->classroom ? $student->classroom->name ?? $student->classroom->classroom_name : 'No classroom';
                    });
                @endphp
                
                <div class="bg-gray-800 rounded-lg border border-gray-700">
                    <div class="p-6 border-b border-gray-700">
                        <h3 class="text-lg font-semibold text-white flex items-center">
                            <i class="fas fa-door-open mr-3 text-indigo-400"></i>Children's Classes
                        </h3>
                    </div>
                    <div class="p-6 space-y-3">
                        @foreach($classroomStats as $classroom => $students)
                            <div class="flex justify-between items-center">
                                <span class="text-gray-400">{{ $classroom }}</span>
                                <span class="text-white font-semibold">{{ $students->count() }} student{{ $students->count() !== 1 ? 's' : '' }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-admin.layout>