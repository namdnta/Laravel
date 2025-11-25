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
                                <span class="text-gray-300">Students</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <h1 class="text-3xl font-bold text-white">Students Management</h1>
                <p class="text-gray-400 mt-1">Manage all student data and information</p>
            </div>
            <div class="flex space-x-3">
                <button onclick="openCreateModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                    <i class="fas fa-plus mr-2"></i>Add Student
                </button>
                <button class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center">
                    <i class="fas fa-download mr-2"></i>Export
                </button>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="bg-green-600 text-white p-4 rounded-lg mb-6 flex items-center">
            <i class="fas fa-check-circle mr-3"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-600 text-white p-4 rounded-lg mb-6 flex items-center">
            <i class="fas fa-exclamation-circle mr-3"></i>
            {{ session('error') }}
        </div>
    @endif

    <!-- Search Bar -->
    <div class="mb-6">
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="fas fa-search text-gray-400"></i>
            </div>
            <input type="text" id="table-search-students" placeholder="Search students..." 
                   class="bg-gray-800 border border-gray-700 text-white rounded-lg pl-10 pr-4 py-2 w-full md:w-96 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
    </div>

    <!-- Students Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($students as $student)
            <div class="bg-gray-800 rounded-lg p-6 border border-gray-700 hover:border-gray-600 transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div class="bg-blue-600 rounded-full p-3">
                        <i class="fas fa-user-graduate text-white text-xl"></i>
                    </div>
                    <div class="flex space-x-2">
                        <button onclick="viewStudent({{ $student->id }})" 
                                class="text-blue-400 hover:text-blue-300 p-2 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button onclick="editStudent({{ $student->id }})" 
                                class="text-green-400 hover:text-green-300 p-2 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deleteStudent({{ $student->id }})" 
                                class="text-red-400 hover:text-red-300 p-2 rounded-lg hover:bg-gray-700">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                
                <h3 class="text-xl font-semibold text-white mb-2">{{ $student->name }}</h3>
                
                <div class="space-y-3">
                    <div class="flex items-center text-sm text-gray-300">
                        <i class="fas fa-id-card mr-2 text-yellow-400"></i>
                        <span>{{ $student->nis }}</span>
                    </div>
                    
                    <div class="flex items-center text-sm text-gray-300">
                        <i class="fas fa-envelope mr-2 text-blue-400"></i>
                        <span class="truncate">{{ $student->email ?? 'No email' }}</span>
                    </div>
                    
                    <div class="flex items-center text-sm text-gray-300">
                        <i class="fas fa-door-open mr-2 text-purple-400"></i>
                        <span>{{ $student->classroom->name ?? 'No class' }}</span>
                    </div>
                    
                    <div class="flex items-center text-sm text-gray-300">
                        <i class="fas fa-user-shield mr-2 text-orange-400"></i>
                        <span>{{ $student->guardian->name ?? 'No guardian' }}</span>
                    </div>
                    
                    <div class="text-xs text-gray-500 pt-2 border-t border-gray-700">
                        Joined: {{ $student->created_at->format('M j, Y') }}
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full">
                <div class="bg-gray-800 rounded-lg p-8 text-center border border-gray-700">
                    <i class="fas fa-user-graduate text-gray-500 text-4xl mb-4"></i>
                    <h3 class="text-xl font-medium text-gray-300 mb-2">No Students Found</h3>
                    <p class="text-gray-500 mb-4">Start by adding your first student to the system.</p>
                    <button onclick="openCreateModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg inline-flex items-center">
                        <i class="fas fa-plus mr-2"></i>Add First Student
                    </button>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($students->hasPages())
        <div class="mt-8">
            {{ $students->links() }}
        </div>
    @endif
                        <svg class="h-3.5 w-3.5 mr-2" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path clip-rule="evenodd" fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" />
                        </svg>
                        Add Student
                    </a>
                </div>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-300">
                    <thead class="text-xs text-gray-300 uppercase bg-gray-700">
                        <tr>
                            <th scope="col" class="px-4 py-3">ID</th>
                            <th scope="col" class="px-4 py-3 min-w-[200px]">Student Name</th>
                            <th scope="col" class="px-4 py-3 min-w-[120px]">Gender</th>
                            <th scope="col" class="px-4 py-3 min-w-[150px]">Classroom</th>
                            <th scope="col" class="px-4 py-3 min-w-[150px]">Guardian</th>
                            <th scope="col" class="px-4 py-3 min-w-[200px]">Email</th>
                            <th scope="col" class="px-4 py-3 min-w-[100px]">
                                <span class="sr-only">Actions</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-gray-800">
                        @forelse ($students as $student)
                            <tr class="border-b border-gray-700 hover:bg-gray-700 transition-colors duration-200">
                                <td class="px-4 py-3 font-medium text-white whitespace-nowrap">
                                    {{ $student->id }}
                                </td>
                                <th scope="row" class="px-4 py-3 font-medium text-white whitespace-nowrap">
                                    <div class="flex items-center space-x-3">
                                        <div class="flex-shrink-0">
                                            <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                                                <span class="text-xs font-semibold text-white uppercase">
                                                    {{ substr($student->nama, 0, 2) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="font-semibold text-white truncate">
                                                {{ $student->nama }}
                                            </p>
                                        </div>
                                    </div>
                                </th>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $student->jenis_kelamin === 'Laki-laki' ? 'bg-blue-100 text-blue-800' : 'bg-pink-100 text-pink-800' }}">
                                        {{ $student->jenis_kelamin }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 font-medium text-white whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="inline-flex items-center bg-green-900 text-green-300 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                            <span class="w-2 h-2 me-1 bg-green-500 rounded-full"></span>
                                            {{ $student->classroom->name ?? 'No Class' }}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-medium text-white whitespace-nowrap">
                                    {{ $student->guardian->name ?? 'No Guardian' }}
                                </td>
                                <td class="px-4 py-3 font-medium text-white whitespace-nowrap">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 text-gray-400 me-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 16">
                                            <path d="m10.036 8.278 9.258-7.79A1.979 1.979 0 0 0 18 0H2A1.987 1.987 0 0 0 .641.541l9.395 7.737Z"/>
                                            <path d="M11.241 9.817c-.36.275-.801.425-1.255.427-.428 0-.845-.138-1.187-.395L0 2.6V14a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V2.5l-8.759 7.317Z"/>
                                        </svg>
                                        <span class="truncate max-w-[150px]">{{ $student->email }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 flex items-center justify-end space-x-2">
                                    <!-- Show Button -->
                                    <button onclick="openViewModal({{ $student->id }})" 
                                       class="flex items-center justify-center px-3 py-2 text-sm font-medium text-center text-white bg-green-600 rounded-lg hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-green-300 transition-colors duration-200">
                                        <svg class="w-4 h-4 me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                        View
                                    </button>
                                    <!-- Edit Button -->
                                    <button onclick="openEditModal({{ $student->id }}, '{{ addslashes($student->nama) }}', '{{ $student->email }}', '{{ $student->tanggal_lahir }}', '{{ $student->jenis_kelamin }}', '{{ addslashes($student->alamat) }}', {{ $student->classroom_id ?? 'null' }}, {{ $student->guardian_id ?? 'null' }})" 
                                       class="flex items-center justify-center px-3 py-2 text-sm font-medium text-center text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 transition-colors duration-200">
                                        <svg class="w-4 h-4 me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                        Edit
                                    </button>
                                    <!-- Delete Button -->
                                    <form action="{{ route('dashboard.students.destroy', $student->id) }}" method="POST" 
                                          onsubmit="return confirm('Are you sure you want to delete {{ $student->nama }}?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="flex items-center justify-center px-3 py-2 text-sm font-medium text-center text-white bg-red-600 rounded-lg hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 transition-colors duration-200">
                                            <svg class="w-4 h-4 me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-12 text-center text-gray-400">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-12 h-12 mb-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                        </svg>
                                        <h3 class="mb-2 text-lg font-medium text-white">No students found</h3>
                                        <p class="text-sm text-gray-400">Add your first student to get started with student management</p>
                                        <a href="{{ route('dashboard.students.create') }}" 
                                           class="mt-4 inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"></path>
                                            </svg>
                                            Add Student
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($students->hasPages())
                <div class="px-6 py-4 bg-gray-800 border-t border-gray-700">
                    <div class="flex items-center justify-between">
                        <div class="flex-1 flex justify-between sm:hidden">
                            @if ($students->onFirstPage())
                                <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-500 bg-gray-600 border border-gray-600 cursor-default leading-5 rounded-md">
                                    « Previous
                                </span>
                            @else
                                <a href="{{ $students->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-300 bg-gray-700 border border-gray-600 leading-5 rounded-md hover:text-white hover:bg-gray-600 focus:outline-none focus:ring ring-blue-300 focus:border-blue-300 active:bg-gray-600 active:text-white transition ease-in-out duration-150">
                                    « Previous
                                </a>
                            @endif

                            @if ($students->hasMorePages())
                                <a href="{{ $students->nextPageUrl() }}" class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-gray-300 bg-gray-700 border border-gray-600 leading-5 rounded-md hover:text-white hover:bg-gray-600 focus:outline-none focus:ring ring-blue-300 focus:border-blue-300 active:bg-gray-600 active:text-white transition ease-in-out duration-150">
                                    Next »
                                </a>
                            @else
                                <span class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-gray-500 bg-gray-600 border border-gray-600 cursor-default leading-5 rounded-md">
                                    Next »
                                </span>
                            @endif
                        </div>

                        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm text-gray-400">
                                    Showing
                                    <span class="font-medium">{{ $students->firstItem() }}</span>
                                    to
                                    <span class="font-medium">{{ $students->lastItem() }}</span>
                                    of
                                    <span class="font-medium">{{ $students->total() }}</span>
                                    results
                                </p>
                            </div>
                            <div>
                                <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                                    {{-- Previous Page Link --}}
                                    @if ($students->onFirstPage())
                                        <span aria-disabled="true" aria-label="« Previous">
                                            <span class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-gray-500 bg-gray-600 border border-gray-600 cursor-default rounded-l-md leading-5" aria-hidden="true">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                                                </svg>
                                            </span>
                                        </span>
                                    @else
                                        <a href="{{ $students->previousPageUrl() }}" rel="prev" class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-gray-300 bg-gray-700 border border-gray-600 rounded-l-md leading-5 hover:text-white hover:bg-gray-600 focus:z-10 focus:outline-none focus:ring ring-blue-300 focus:border-blue-300 active:bg-gray-600 active:text-white transition ease-in-out duration-150" aria-label="« Previous">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                                            </svg>
                                        </a>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @foreach ($students->getUrlRange(1, $students->lastPage()) as $page => $url)
                                        @if ($page == $students->currentPage())
                                            <span aria-current="page">
                                                <span class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-white bg-blue-600 border border-blue-600 cursor-default leading-5">{{ $page }}</span>
                                            </span>
                                        @else
                                            <a href="{{ $url }}" class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium text-gray-300 bg-gray-700 border border-gray-600 leading-5 hover:text-white hover:bg-gray-600 focus:z-10 focus:outline-none focus:ring ring-blue-300 focus:border-blue-300 active:bg-gray-600 active:text-white transition ease-in-out duration-150" aria-label="Go to page {{ $page }}">{{ $page }}</a>
                                        @endif
                                    @endforeach

                                    {{-- Next Page Link --}}
                                    @if ($students->hasMorePages())
                                        <a href="{{ $students->nextPageUrl() }}" rel="next" class="relative inline-flex items-center px-2 py-2 -ml-px text-sm font-medium text-gray-300 bg-gray-700 border border-gray-600 rounded-r-md leading-5 hover:text-white hover:bg-gray-600 focus:z-10 focus:outline-none focus:ring ring-blue-300 focus:border-blue-300 active:bg-gray-600 active:text-white transition ease-in-out duration-150" aria-label="Next »">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                            </svg>
                                        </a>
                                    @else
                                        <span aria-disabled="true" aria-label="Next »">
                                            <span class="relative inline-flex items-center px-2 py-2 -ml-px text-sm font-medium text-gray-500 bg-gray-600 border border-gray-600 cursor-default rounded-r-md leading-5" aria-hidden="true">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                                </svg>
                                            </span>
                                        </span>
                                    @endif
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Create Student Modal -->
    <div id="createModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-gray-800 rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center p-6 border-b border-gray-700">
                <h2 class="text-xl font-semibold text-white">Add New Student</h2>
                <button onclick="closeCreateModal()" class="text-gray-400 hover:text-gray-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div class="p-6">
                <form action="{{ route('dashboard.students.store') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Name -->
                        <div>
                            <label for="nama" class="block mb-2 text-sm font-medium text-gray-300">
                                Student Name <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="nama" id="nama" required
                                class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 placeholder-gray-400"
                                placeholder="Enter student full name">
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block mb-2 text-sm font-medium text-gray-300">
                                Email Address <span class="text-red-400">*</span>
                            </label>
                            <input type="email" name="email" id="email" required
                                class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 placeholder-gray-400"
                                placeholder="student@example.com">
                        </div>

                        <!-- Birth Date -->
                        <div>
                            <label for="tanggal_lahir" class="block mb-2 text-sm font-medium text-gray-300">
                                Birth Date <span class="text-red-400">*</span>
                            </label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir" required
                                class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                        </div>

                        <!-- Gender -->
                        <div>
                            <label for="jenis_kelamin" class="block mb-2 text-sm font-medium text-gray-300">
                                Gender <span class="text-red-400">*</span>
                            </label>
                            <select name="jenis_kelamin" id="jenis_kelamin" required
                                class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                <option value="">Select Gender</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>

                        <!-- Classroom -->
                        <div>
                            <label for="classroom_id" class="block mb-2 text-sm font-medium text-gray-300">
                                Classroom <span class="text-red-400">*</span>
                            </label>
                            <select name="classroom_id" id="classroom_id" required
                                class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                <option value="">Select Classroom</option>
                                @foreach($classrooms as $classroom)
                                    <option value="{{ $classroom->id }}">{{ $classroom->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Guardian -->
                        <div>
                            <label for="guardian_id" class="block mb-2 text-sm font-medium text-gray-300">
                                Guardian
                            </label>
                            <select name="guardian_id" id="guardian_id"
                                class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                <option value="">Select Guardian (Optional)</option>
                                @foreach($guardians as $guardian)
                                    <option value="{{ $guardian->id }}">{{ $guardian->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="mb-6">
                        <label for="alamat" class="block mb-2 text-sm font-medium text-gray-300">
                            Address <span class="text-red-400">*</span>
                        </label>
                        <textarea name="alamat" id="alamat" rows="4" required
                            class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 placeholder-gray-400"
                            placeholder="Enter complete address"></textarea>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex justify-end space-x-4">
                        <button type="button" onclick="closeCreateModal()"
                            class="px-4 py-2 text-sm font-medium text-gray-300 bg-gray-600 border border-gray-600 rounded-lg hover:bg-gray-700 focus:ring-4 focus:ring-gray-700">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-500">
                            Add Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Student Modal -->
    <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-gray-800 rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center p-6 border-b border-gray-700">
                <h2 class="text-xl font-semibold text-white">Edit Student</h2>
                <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div class="p-6">
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Name -->
                        <div>
                            <label for="edit_nama" class="block mb-2 text-sm font-medium text-gray-300">
                                Student Name <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="nama" id="edit_nama" required
                                class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 placeholder-gray-400"
                                placeholder="Enter student full name">
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="edit_email" class="block mb-2 text-sm font-medium text-gray-300">
                                Email Address <span class="text-red-400">*</span>
                            </label>
                            <input type="email" name="email" id="edit_email" required
                                class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 placeholder-gray-400"
                                placeholder="student@example.com">
                        </div>

                        <!-- Birth Date -->
                        <div>
                            <label for="edit_tanggal_lahir" class="block mb-2 text-sm font-medium text-gray-300">
                                Birth Date <span class="text-red-400">*</span>
                            </label>
                            <input type="date" name="tanggal_lahir" id="edit_tanggal_lahir" required
                                class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                        </div>

                        <!-- Gender -->
                        <div>
                            <label for="edit_jenis_kelamin" class="block mb-2 text-sm font-medium text-gray-300">
                                Gender <span class="text-red-400">*</span>
                            </label>
                            <select name="jenis_kelamin" id="edit_jenis_kelamin" required
                                class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                <option value="">Select Gender</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>

                        <!-- Classroom -->
                        <div>
                            <label for="edit_classroom_id" class="block mb-2 text-sm font-medium text-gray-300">
                                Classroom <span class="text-red-400">*</span>
                            </label>
                            <select name="classroom_id" id="edit_classroom_id" required
                                class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                <option value="">Select Classroom</option>
                                @foreach($classrooms as $classroom)
                                    <option value="{{ $classroom->id }}">{{ $classroom->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Guardian -->
                        <div>
                            <label for="edit_guardian_id" class="block mb-2 text-sm font-medium text-gray-300">
                                Guardian
                            </label>
                            <select name="guardian_id" id="edit_guardian_id"
                                class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                <option value="">Select Guardian (Optional)</option>
                                @foreach($guardians as $guardian)
                                    <option value="{{ $guardian->id }}">{{ $guardian->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="mb-6">
                        <label for="edit_alamat" class="block mb-2 text-sm font-medium text-gray-300">
                            Address <span class="text-red-400">*</span>
                        </label>
                        <textarea name="alamat" id="edit_alamat" rows="4" required
                            class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 placeholder-gray-400"
                            placeholder="Enter complete address"></textarea>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex justify-end space-x-4">
                        <button type="button" onclick="closeEditModal()"
                            class="px-4 py-2 text-sm font-medium text-gray-300 bg-gray-600 border border-gray-600 rounded-lg hover:bg-gray-700 focus:ring-4 focus:ring-gray-700">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-500">
                            Update Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Student Modal -->
    <div id="viewModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
        <div class="bg-gray-800 rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center p-6 border-b border-gray-700">
                <h2 class="text-xl font-semibold text-white">Student Details</h2>
                <button onclick="closeViewModal()" class="text-gray-400 hover:text-gray-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div class="p-6" id="viewModalContent">
                <!-- Content will be loaded dynamically -->
            </div>
        </div>
    </div>

    <script>
        // Search functionality
        document.getElementById('table-search-students').addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('tbody tr');
            
            tableRows.forEach(row => {
                const studentName = row.querySelector('th p')?.textContent?.toLowerCase() || '';
                const email = row.querySelector('td:nth-child(6) span')?.textContent?.toLowerCase() || '';
                const classroom = row.querySelector('td:nth-child(4)')?.textContent?.toLowerCase() || '';
                const guardian = row.querySelector('td:nth-child(5)')?.textContent?.toLowerCase() || '';
                
                if (studentName.includes(searchValue) || 
                    email.includes(searchValue) || 
                    classroom.includes(searchValue) || 
                    guardian.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Modal Functions
        function openCreateModal() {
            document.getElementById('createModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeCreateModal() {
            document.getElementById('createModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
            // Reset form
            document.querySelector('#createModal form').reset();
        }

        function openEditModal(id, nama, email, tanggalLahir, jenisKelamin, alamat, classroomId, guardianId) {
            // Set form action
            document.getElementById('editForm').action = `/dashboard/students/${id}`;
            
            // Populate form fields
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_tanggal_lahir').value = tanggalLahir;
            document.getElementById('edit_jenis_kelamin').value = jenisKelamin;
            document.getElementById('edit_alamat').value = alamat;
            document.getElementById('edit_classroom_id').value = classroomId;
            document.getElementById('edit_guardian_id').value = guardianId || '';
            
            document.getElementById('editModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function openViewModal(id) {
            // Show loading state
            document.getElementById('viewModalContent').innerHTML = `
                <div class="flex items-center justify-center py-8">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
                    <span class="ml-3 text-gray-400">Loading student details...</span>
                </div>
            `;
            
            document.getElementById('viewModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            
            // Fetch student details via AJAX
            fetch(`/students/${id}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .then(response => response.json())
                .then(data => {
                    document.getElementById('viewModalContent').innerHTML = data.html;
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('viewModalContent').innerHTML = `
                        <div class="text-center py-8">
                            <p class="text-red-400">Error loading student details</p>
                        </div>
                    `;
                });
        }

        function closeViewModal() {
            document.getElementById('viewModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Close modals when clicking outside
        document.addEventListener('click', function(event) {
            const modals = ['createModal', 'editModal', 'viewModal'];
            
            modals.forEach(modalId => {
                const modal = document.getElementById(modalId);
                if (event.target === modal) {
                    modal.classList.add('hidden');
                    document.body.style.overflow = 'auto';
                }
            });
        });

        // Close modals with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const modals = ['createModal', 'editModal', 'viewModal'];
                modals.forEach(modalId => {
                    document.getElementById(modalId).classList.add('hidden');
                });
                document.body.style.overflow = 'auto';
            }
        });
    </script>
</x-admin.layout>