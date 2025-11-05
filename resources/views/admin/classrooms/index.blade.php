<x-admin.layout>
    <div class="p-4 bg-gray-900 block sm:flex items-center justify-between border-b border-gray-700 lg:mt-1.5">
        <div class="w-full mb-1">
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
                                <span class="text-gray-400">Classrooms</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <h1 class="text-xl font-semibold text-white sm:text-2xl">All Classrooms</h1>
            </div>
            <div class="sm:flex">
                <div class="items-center hidden mb-3 sm:flex sm:divide-x sm:divide-gray-700 sm:mb-0">
                    <form class="lg:pr-3" action="#" method="GET">
                        <label for="classrooms-search" class="sr-only">Search</label>
                        <div class="relative mt-1 lg:w-64 xl:w-96">
                            <input type="text" name="search" id="classrooms-search" class="bg-gray-800 border border-gray-700 text-white sm:text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 placeholder-gray-400" placeholder="Search for classrooms">
                        </div>
                    </form>
                </div>
                <div class="flex items-center ml-auto space-x-2 sm:space-x-3">
                    <a href="{{ route('classrooms.create') }}" class="inline-flex items-center justify-center w-1/2 px-3 py-2 text-sm font-medium text-center text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-800 sm:w-auto">
                        <i class="fas fa-plus w-5 h-5 mr-2 -ml-1"></i>
                        Add Classroom
                    </a>
                    <a href="#" class="inline-flex items-center justify-center w-1/2 px-3 py-2 text-sm font-medium text-center text-gray-300 border border-gray-600 rounded-lg hover:bg-gray-700 focus:ring-4 focus:ring-gray-800 sm:w-auto">
                        <i class="fas fa-download w-5 h-5 mr-2 -ml-1"></i>
                        Export
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="flex flex-col">
        <div class="overflow-x-auto">
            <div class="inline-block min-w-full align-middle">
                <div class="overflow-hidden shadow">
                    <table class="min-w-full divide-y divide-gray-700 table-fixed">
                        <thead class="bg-gray-800">
                            <tr>
                                <th scope="col" class="p-4">
                                    <div class="flex items-center">
                                        <input id="checkbox-all" aria-describedby="checkbox-1" type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-700 border-gray-600 rounded focus:ring-blue-500 focus:ring-2">
                                        <label for="checkbox-all" class="sr-only">checkbox</label>
                                    </div>
                                </th>
                                <th scope="col" class="p-4 text-xs font-medium text-left text-gray-400 uppercase">
                                    Classroom Name
                                </th>
                                <th scope="col" class="p-4 text-xs font-medium text-left text-gray-400 uppercase">
                                    Grade Level
                                </th>
                                <th scope="col" class="p-4 text-xs font-medium text-left text-gray-400 uppercase">
                                    Capacity
                                </th>
                                <th scope="col" class="p-4 text-xs font-medium text-left text-gray-400 uppercase">
                                    Current Students
                                </th>
                                <th scope="col" class="p-4 text-xs font-medium text-left text-gray-400 uppercase">
                                    Location
                                </th>
                                <th scope="col" class="p-4 text-xs font-medium text-left text-gray-400 uppercase">
                                    Status
                                </th>
                                <th scope="col" class="p-4 text-xs font-medium text-left text-gray-400 uppercase">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-gray-900 divide-y divide-gray-700">
                            @forelse($classrooms as $classroom)
                            <tr class="hover:bg-gray-800">
                                <td class="p-4 w-4">
                                    <div class="flex items-center">
                                        <input id="checkbox-{{ $classroom->id }}" aria-describedby="checkbox-1" type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-700 border-gray-600 rounded focus:ring-blue-500 focus:ring-2">
                                        <label for="checkbox-{{ $classroom->id }}" class="sr-only">checkbox</label>
                                    </div>
                                </td>
                                <td class="p-4 text-base font-medium text-white whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 flex-shrink-0">
                                            <div class="h-10 w-10 rounded-full bg-purple-600 flex items-center justify-center">
                                                <i class="fas fa-school text-white"></i>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-base font-medium text-white">{{ $classroom->classroom_name }}</div>
                                            <div class="text-sm text-gray-400">{{ $classroom->description ?? 'No description' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4 text-base font-medium text-gray-300 whitespace-nowrap">{{ $classroom->grade_level ?? 'N/A' }}</td>
                                <td class="p-4 text-base font-medium text-gray-300 whitespace-nowrap">{{ $classroom->capacity ?? 'N/A' }}</td>
                                <td class="p-4 text-base font-medium text-gray-300 whitespace-nowrap">
                                    @if($classroom->students && $classroom->students->count() > 0)
                                        <span class="text-blue-400">{{ $classroom->students->count() }} students</span>
                                    @else
                                        <span class="text-gray-500">No students</span>
                                    @endif
                                </td>
                                <td class="p-4 text-base font-medium text-gray-300 whitespace-nowrap">{{ $classroom->location ?? 'N/A' }}</td>
                                <td class="p-4 text-base font-medium text-gray-300 whitespace-nowrap">
                                    <span class="bg-green-100 text-green-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded-md border border-green-100">Active</span>
                                </td>
                                <td class="p-4 space-x-2 whitespace-nowrap">
                                    <a href="{{ route('classrooms.show', $classroom->id) }}" class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-800">
                                        <i class="fas fa-eye w-4 h-4 mr-2"></i>
                                        View
                                    </a>
                                    <a href="{{ route('classrooms.edit', $classroom->id) }}" class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-green-600 rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-800">
                                        <i class="fas fa-edit w-4 h-4 mr-2"></i>
                                        Edit
                                    </a>
                                    <form action="{{ route('classrooms.destroy', $classroom->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-red-600 rounded-lg hover:bg-red-700 focus:ring-4 focus:ring-red-800" onclick="return confirm('Are you sure you want to delete this classroom?')">
                                            <i class="fas fa-trash w-4 h-4 mr-2"></i>
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="p-4 text-center text-gray-400">
                                    <div class="flex flex-col items-center justify-center py-8">
                                        <i class="fas fa-school text-6xl text-gray-600 mb-4"></i>
                                        <h3 class="text-lg font-medium text-gray-400 mb-2">No classrooms found</h3>
                                        <p class="text-gray-500 mb-4">Get started by adding a new classroom.</p>
                                        <a href="{{ route('classrooms.create') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-800">
                                            <i class="fas fa-plus w-4 h-4 mr-2"></i>
                                            Add Classroom
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    @if(isset($classrooms) && $classrooms->hasPages())
    <div class="sticky bottom-0 right-0 items-center w-full p-4 bg-gray-900 border-t border-gray-700 sm:flex sm:justify-between">
        <div class="flex items-center mb-4 sm:mb-0">
            <span class="text-sm font-normal text-gray-400">
                Showing {{ $classrooms->firstItem() }}-{{ $classrooms->lastItem() }} of {{ $classrooms->total() }} classrooms
            </span>
        </div>
        <div class="flex items-center space-x-3">
            {{ $classrooms->links() }}
        </div>
    </div>
    @endif
</x-admin.layout>