<x-admin.layout>
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <nav class="flex mb-3" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 text-sm">
                        <li class="inline-flex items-center">
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-400 hover:text-blue-400">
                                <i class="fas fa-home mr-2"></i>Home
                            </a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-gray-500 mx-2"></i>
                                <span class="text-gray-300">Subjects</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <h1 class="text-3xl font-bold text-white">Subjects Management</h1>
                <p class="text-gray-400 mt-1">Manage academic subjects and curriculum</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.subjects.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                    <i class="fas fa-plus mr-2"></i>Add Subject
                </a>
                <button class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center">
                    <i class="fas fa-download mr-2"></i>Export
                </button>
            </div>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="mb-6">
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-search text-gray-400"></i>
            </div>
            <input type="text" placeholder="Search subjects..." 
                   class="bg-gray-800 border border-gray-700 text-white rounded-lg pl-10 pr-4 py-2 w-full md:w-96 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
    </div>

    <!-- Subjects Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($subjects as $subject)
            <div class="bg-gray-800 rounded-lg p-6 border border-gray-700 hover:border-gray-600 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-purple-600 rounded-full p-3">
                        <i class="fas fa-book-open text-white text-xl"></i>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.subjects.show', $subject->id) }}" 
                           class="text-blue-400 hover:text-blue-300 p-2 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.subjects.edit', $subject->id) }}" 
                           class="text-green-400 hover:text-green-300 p-2 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-edit"></i>
                        </a>
                    </div>
                </div>
                
                <h3 class="text-xl font-semibold text-white mb-2">{{ $subject->name ?? $subject->nama }}</h3>
                
                <div class="space-y-3">
                    @if($subject->description ?? $subject->deskripsi)
                        <div class="flex items-start text-sm text-gray-300">
                            <i class="fas fa-info-circle mr-2 text-blue-400 mt-1"></i>
                            <span class="line-clamp-2">{{ Str::limit($subject->description ?? $subject->deskripsi, 60) }}</span>
                        </div>
                    @endif
                    
                    @if($subject->teachers && $subject->teachers->count() > 0)
                        <div class="space-y-2">
                            <div class="flex items-center text-sm text-gray-300">
                                <i class="fas fa-users mr-2 text-green-400"></i>
                                <span>{{ $subject->teachers->count() }} teacher(s)</span>
                            </div>
                            <div class="flex flex-wrap gap-1">
                                @foreach($subject->teachers->take(3) as $teacher)
                                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-1 rounded-full">
                                        {{ $teacher->nama ?? $teacher->name }}
                                    </span>
                                @endforeach
                                @if($subject->teachers->count() > 3)
                                    <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2 py-1 rounded-full">
                                        +{{ $subject->teachers->count() - 3 }} more
                                    </span>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="text-sm text-gray-500">
                            <i class="fas fa-info-circle mr-2"></i>No teachers assigned
                        </div>
                    @endif
                    
                    <div class="text-xs text-gray-500 pt-2 border-t border-gray-700">
                        Created: {{ $subject->created_at->format('M j, Y') }}
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full">
                <div class="bg-gray-800 rounded-lg p-8 text-center border border-gray-700">
                    <i class="fas fa-book-open text-gray-500 text-4xl mb-4"></i>
                    <h3 class="text-xl font-medium text-gray-300 mb-2">No Subjects Found</h3>
                    <p class="text-gray-500 mb-4">Get started by creating your first subject.</p>
                    <a href="{{ route('admin.subjects.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
                        <i class="fas fa-plus mr-2"></i>Add First Subject
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($subjects->hasPages())
        <div class="mt-8">
            {{ $subjects->links() }}
        </div>
    @endif
</x-admin.layout>