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
                                <span class="text-gray-300">Classrooms</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <h1 class="text-3xl font-bold text-white">Classrooms Management</h1>
                <p class="text-gray-400 mt-1">Manage all classrooms in the system</p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('admin.classrooms.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                    <i class="fas fa-plus mr-2"></i>Add Classroom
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
            <input type="text" placeholder="Search classrooms..." 
                   class="bg-gray-800 border border-gray-700 text-white rounded-lg pl-10 pr-4 py-2 w-full md:w-96 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
    </div>

    <!-- Classrooms Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($classrooms as $classroom)
            <div class="bg-gray-800 rounded-lg p-6 border border-gray-700 hover:border-gray-600 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-indigo-600 rounded-full p-3">
                        <i class="fas fa-door-open text-white text-xl"></i>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.classrooms.show', $classroom->id) }}" 
                           class="text-blue-400 hover:text-blue-300 p-2 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.classrooms.edit', $classroom->id) }}" 
                           class="text-green-400 hover:text-green-300 p-2 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-edit"></i>
                        </a>
                        <!-- Delete removed for classrooms as they are referenced -->
                    </div>
                </div>
                
                <h3 class="text-xl font-semibold text-white mb-2">{{ $classroom->name }}</h3>
                
                <div class="space-y-3">
                    <div class="flex items-center text-sm text-gray-300">
                        <i class="fas fa-users mr-2 text-blue-400"></i>
                        <span>{{ $classroom->students_count ?? $classroom->students->count() }} students</span>
                    </div>
                    
                    <div class="flex items-center text-sm text-gray-300">
                        <i class="fas fa-layer-group mr-2 text-purple-400"></i>
                        <span>Grade {{ substr($classroom->name, 0, 2) }}</span>
                    </div>
                    
                    <div class="flex items-center text-sm text-gray-300">
                        <i class="fas fa-code mr-2 text-green-400"></i>
                        <span>PPLG Program</span>
                    </div>
                    
                    <div class="text-xs text-gray-500 pt-2 border-t border-gray-700">
                        Created: {{ $classroom->created_at->format('M j, Y') }}
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full">
                <div class="bg-gray-800 rounded-lg p-8 text-center border border-gray-700">
                    <i class="fas fa-door-open text-gray-500 text-4xl mb-4"></i>
                    <h3 class="text-xl font-medium text-gray-300 mb-2">No Classrooms Found</h3>
                    <p class="text-gray-500 mb-4">Get started by adding your first classroom.</p>
                    <a href="{{ route('admin.classrooms.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
                        <i class="fas fa-plus mr-2"></i>Add First Classroom
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($classrooms->hasPages())
        <div class="mt-8">
            {{ $classrooms->links() }}
        </div>
    @endif
</x-admin.layout>
