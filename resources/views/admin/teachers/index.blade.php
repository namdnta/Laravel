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
                                <span class="text-gray-400">Teachers</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <h1 class="text-xl font-semibold text-white sm:text-2xl">All Teachers</h1>
            </div>
            <div class="sm:flex">
                <div class="items-center hidden mb-3 sm:flex sm:divide-x sm:divide-gray-700 sm:mb-0">
                    <form class="lg:pr-3" action="#" method="GET">
                        <label for="teachers-search" class="sr-only">Search</label>
                        <div class="relative mt-1 lg:w-64 xl:w-96">
                            <input type="text" name="search" id="teachers-search" class="bg-gray-800 border border-gray-700 text-white sm:text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 placeholder-gray-400" placeholder="Search for teachers">
                        </div>
                    </form>
                </div>
                <div class="flex items-center ml-auto space-x-2 sm:space-x-3">
                    <a href="{{ route('teachers.create') }}" class="inline-flex items-center justify-center w-1/2 px-3 py-2 text-sm font-medium text-center text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-800 sm:w-auto">
                        <i class="fas fa-plus w-5 h-5 mr-2 -ml-1"></i>
                        Add Teacher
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
                                    Teacher Name
                                </th>
                                <th scope="col" class="p-4 text-xs font-medium text-left text-gray-400 uppercase">
                                    Employee ID
                                </th>
                                <th scope="col" class="p-4 text-xs font-medium text-left text-gray-400 uppercase">
                                    Email
                                </th>
                                <th scope="col" class="p-4 text-xs font-medium text-left text-gray-400 uppercase">
                                    Phone
                                </th>
                                <th scope="col" class="p-4 text-xs font-medium text-left text-gray-400 uppercase">
                                    Subjects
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
                            @forelse($teachers as $teacher)
                            <tr class="hover:bg-gray-800">
                                <td class="p-4 w-4">
                                    <div class="flex items-center">
                                        <input id="checkbox-{{ $teacher->id }}" aria-describedby="checkbox-1" type="checkbox" class="w-4 h-4 text-blue-600 bg-gray-700 border-gray-600 rounded focus:ring-blue-500 focus:ring-2">
                                        <label for="checkbox-{{ $teacher->id }}" class="sr-only">checkbox</label>
                                    </div>
                                </td>
                                <td class="p-4 text-base font-medium text-white whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 flex-shrink-0">
                                            <div class="h-10 w-10 rounded-full bg-green-600 flex items-center justify-center">
                                                <span class="text-sm font-medium text-white">{{ substr($teacher->nama, 0, 1) }}</span>
                                            </div>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div class="text-base font-medium text-white">{{ $teacher->nama }}</div>
                                            <div class="text-sm text-gray-400">{{ $teacher->specialization ?? 'General' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4 text-base font-medium text-gray-300 whitespace-nowrap">{{ $teacher->employee_id ?? 'N/A' }}</td>
                                <td class="p-4 text-base font-medium text-gray-300 whitespace-nowrap">{{ $teacher->email ?? 'N/A' }}</td>
                                <td class="p-4 text-base font-medium text-gray-300 whitespace-nowrap">{{ $teacher->phone ?? 'N/A' }}</td>
                                <td class="p-4 text-base font-medium text-gray-300 whitespace-nowrap">
                                    @if($teacher->subjects && $teacher->subjects->count() > 0)
                                        <div class="flex flex-wrap gap-1">
                                            @foreach($teacher->subjects->take(2) as $subject)
                                                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">{{ $subject->subject_name }}</span>
                                            @endforeach
                                            @if($teacher->subjects->count() > 2)
                                                <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded-full">+{{ $teacher->subjects->count() - 2 }}</span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-gray-500">No subjects assigned</span>
                                    @endif
                                </td>
                                <td class="p-4 text-base font-medium text-gray-300 whitespace-nowrap">
                                    <span class="bg-green-100 text-green-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded-md border border-green-100">Active</span>
                                </td>
                                <td class="p-4 space-x-2 whitespace-nowrap">
                                    <a href="{{ route('teachers.show', $teacher->id) }}" class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-800">
                                        <i class="fas fa-eye w-4 h-4 mr-2"></i>
                                        View
                                    </a>
                                    <a href="{{ route('teachers.edit', $teacher->id) }}" class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-green-600 rounded-lg hover:bg-green-700 focus:ring-4 focus:ring-green-800">
                                        <i class="fas fa-edit w-4 h-4 mr-2"></i>
                                        Edit
                                    </a>
                                    <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-white bg-red-600 rounded-lg hover:bg-red-700 focus:ring-4 focus:ring-red-800" onclick="return confirm('Are you sure you want to delete this teacher?')">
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
                                        <i class="fas fa-chalkboard-teacher text-6xl text-gray-600 mb-4"></i>
                                        <h3 class="text-lg font-medium text-gray-400 mb-2">No teachers found</h3>
                                        <p class="text-gray-500 mb-4">Get started by adding a new teacher.</p>
                                        <a href="{{ route('teachers.create') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-800">
                                            <i class="fas fa-plus w-4 h-4 mr-2"></i>
                                            Add Teacher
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
    
    @if(isset($teachers) && $teachers->hasPages())
    <div class="sticky bottom-0 right-0 items-center w-full p-4 bg-gray-900 border-t border-gray-700 sm:flex sm:justify-between">
        <div class="flex items-center mb-4 sm:mb-0">
            <span class="text-sm font-normal text-gray-400">
                Showing {{ $teachers->firstItem() }}-{{ $teachers->lastItem() }} of {{ $teachers->total() }} teachers
            </span>
        </div>
        <div class="flex items-center space-x-3">
            {{ $teachers->links() }}
        </div>
    </div>
    @endif
</x-admin.layout>