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
                            <a href="{{ route('admin.subjects.index') }}" class="text-gray-300 hover:text-blue-400">Subjects</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-1"></i>
                            <span class="text-gray-400">{{ $subject->name }}</span>
                        </div>
                    </li>
                </ol>
            </nav>
            <h1 class="text-xl font-semibold text-white sm:text-2xl">Subject Details</h1>
        </div>

        <div class="bg-gray-800 rounded-lg shadow-xl p-6">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center">
                    <div class="bg-purple-600 rounded-full p-3 mr-4">
                        <i class="fas fa-book-open text-white text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">{{ $subject->name }}</h2>
                        <p class="text-gray-400">{{ $subject->teachers_count ?? $subject->teachers->count() }} teachers assigned</p>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.subjects.edit', $subject) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <a href="{{ route('admin.subjects.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                        <i class="fas fa-arrow-left mr-2"></i>Back
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Subject Name</label>
                        <p class="text-white">{{ $subject->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Created Date</label>
                        <p class="text-white">{{ $subject->created_at->format('F j, Y') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Last Updated</label>
                        <p class="text-white">{{ $subject->updated_at->format('F j, Y') }}</p>
                    </div>
                </div>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400">Assigned Teachers</label>
                        <div class="text-white">
                            @if($subject->teachers->count() > 0)
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach($subject->teachers as $teacher)
                                        <li>
                                            <a href="{{ route('admin.teachers.show', $teacher) }}" class="text-blue-400 hover:text-blue-300">
                                                {{ $teacher->nama }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-gray-400">No teachers assigned to this subject</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Note: Delete functionality removed as subjects are referenced by teachers -->
        </div>
    </div>
</x-admin.layout>