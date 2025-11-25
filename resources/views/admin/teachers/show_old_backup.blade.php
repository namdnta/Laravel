<x-admin.layout>
    <div class="p-4 bg-gray-900">
        <div class="mb-4">
            <nav class="flex mb-5" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 text-sm font-medium md:space-x-2">
                    <li class="inline-flex items-center">
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-gray-300 hover:text-blue-400">
                            <i class="fas fa-home w-5 h-5 mr-2.5"></i>
                            Home
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-1"></i>
                            <a href="{{ route('admin.teachers.index') }}" class="text-gray-300 hover:text-blue-400">Teachers</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-1"></i>
                            <span class="text-gray-400">{{ $teacher->nama }}</span>
                        </div>
                    </li>
                </ol>
            </nav>
            <h1 class="text-xl font-semibold text-white sm:text-2xl">Teacher Details</h1>
        </div>

        <div class="bg-gray-800 rounded-lg shadow-xl p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <div class="bg-green-600 rounded-full p-3 mr-4">
                        <i class="fas fa-chalkboard-teacher text-white text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">{{ $teacher->nama }}</h2>
                        <p class="text-gray-400">{{ $teacher->subject->name ?? 'No Subject Assigned' }}</p>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.teachers.edit', $teacher) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <a href="{{ route('admin.teachers.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                        <i class="fas fa-arrow-left mr-2"></i>Back
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Full Name</label>
                        <p class="text-white">{{ $teacher->nama }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Email</label>
                        <p class="text-white">{{ $teacher->email }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Phone Number</label>
                        <p class="text-white">{{ $teacher->phone_number }}</p>
                    </div>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Subject</label>
                        <p class="text-white">{{ $teacher->subject->name ?? 'Not Assigned' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Address</label>
                        <p class="text-white">{{ $teacher->alamat ?: 'Not provided' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Joined Date</label>
                        <p class="text-white">{{ $teacher->created_at->format('F j, Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin.layout>