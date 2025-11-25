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
                            <a href="{{ route('admin.guardians.index') }}" class="text-gray-300 hover:text-blue-400">Guardians</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-1"></i>
                            <span class="text-gray-400">{{ $guardian->name }}</span>
                        </div>
                    </li>
                </ol>
            </nav>
            <h1 class="text-xl font-semibold text-white sm:text-2xl">Guardian Details</h1>
        </div>

        <div class="bg-gray-800 rounded-lg shadow-xl p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <div class="bg-orange-600 rounded-full p-3 mr-4">
                        <i class="fas fa-user-friends text-white text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">{{ $guardian->name }}</h2>
                        <p class="text-gray-400">{{ $guardian->job }}</p>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.guardians.edit', $guardian) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <a href="{{ route('admin.guardians.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                        <i class="fas fa-arrow-left mr-2"></i>Back
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Full Name</label>
                        <p class="text-white">{{ $guardian->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Job/Occupation</label>
                        <p class="text-white">{{ $guardian->job }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Phone Number</label>
                        <p class="text-white">{{ $guardian->phone }}</p>
                    </div>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Email</label>
                        <p class="text-white">{{ $guardian->email }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Registered Date</label>
                        <p class="text-white">{{ $guardian->created_at->format('F j, Y') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Students Count</label>
                        <p class="text-white">{{ $guardian->students_count ?? $guardian->students->count() }} students</p>
                    </div>
                </div>
            </div>

            @if($guardian->students->count() > 0)
                <div class="mt-6 pt-6 border-t border-gray-700">
                    <h3 class="text-lg font-medium text-white mb-4">Associated Students</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($guardian->students as $student)
                            <div class="bg-gray-700 rounded-lg p-3">
                                <div class="flex items-center">
                                    <div class="bg-blue-600 rounded-full p-2 mr-3">
                                        <i class="fas fa-user-graduate text-white text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="text-white font-medium">{{ $student->nama }}</p>
                                        <p class="text-gray-400 text-sm">{{ $student->classroom->name ?? 'No Class' }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($guardian->students->count() == 0)
                <div class="mt-6 pt-6 border-t border-gray-700">
                    <div class="flex justify-end">
                        <form action="{{ route('admin.guardians.destroy', $guardian) }}" method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this guardian? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                                <i class="fas fa-trash mr-2"></i>Delete Guardian
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="mt-6 pt-6 border-t border-gray-700">
                    <p class="text-gray-400 text-sm">
                        <i class="fas fa-info-circle mr-2"></i>
                        This guardian cannot be deleted because they have students assigned to them.
                    </p>
                </div>
            @endif
        </div>
    </div>
</x-admin.layout>