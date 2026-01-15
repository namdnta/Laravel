<x-layout>
    <div class="relative min-h-screen py-12 px-4">
        <!-- Main container - lebih lebar lagi -->
        <div class="relative bg-white backdrop-blur-lg bg-opacity-95 overflow-hidden shadow-2xl rounded-3xl border border-gray-100 max-w-[90rem] mx-auto mt-8">
            <div class="px-6 py-12 sm:px-12 sm:py-16">
                <!-- Header -->
                <div class="text-center mb-16 mt-4">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full mb-8 shadow-lg">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                        </svg>
                    </div>
                    <h1 class="text-4xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent mb-4">
                        Data Teachers
                    </h1>
                </div>

                <!-- Search Form -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 mb-8 overflow-hidden">
                    <div class="p-6">
                        <form method="GET" action="{{ route('teachers.index') }}" class="flex flex-col sm:flex-row gap-4">
                            <div class="flex-1">
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>
                                    <input type="text" 
                                           name="search" 
                                           value="{{ request('search') }}" 
                                           placeholder="Cari berdasarkan nama, email, telepon, alamat, atau mata pelajaran..."
                                           class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-xl leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-150 ease-in-out">
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <button type="submit" 
                                        class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-indigo-500 to-purple-600 text-white font-medium rounded-xl hover:from-indigo-600 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition duration-150 ease-in-out shadow-lg">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    Search
                                </button>
                                @if(request('search'))
                                    <a href="{{ route('teachers.index') }}" 
                                       class="inline-flex items-center px-6 py-3 bg-gray-500 text-white font-medium rounded-xl hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition duration-150 ease-in-out shadow-lg">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        Clear
                                    </a>
                                @endif
                            </div>
                        </form>
                        @if(request('search'))
                            <div class="mt-4 text-sm text-gray-600">
                                Menampilkan hasil pencarian untuk: <span class="font-semibold text-indigo-600">"{{ request('search') }}"</span>
                                <span class="text-gray-500">({{ $teachers->count() }} hasil ditemukan)</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Students Table - Full Width -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 mb-8 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-full divide-y divide-gray-200">
                            <thead class="bg-gradient-to-r from-indigo-500 to-purple-600">
                                <tr>
                                    <th class="px-6 py-6 text-left text-xs font-medium text-white uppercase tracking-wider w-20">
                                        ID
                                    </th>
                                    <th class="px-8 py-6 text-left text-xs font-medium text-white uppercase tracking-wider w-64">
                                        Nama
                                    </th>
                                    <th class="px-8 py-6 text-left text-xs font-medium text-white uppercase tracking-wider w-32">
                                        Mata Pelajaran
                                    </th>
                                    <th class="px-8 py-6 text-left text-xs font-medium text-white uppercase tracking-wider w-40">
                                        Phone number
                                    </th>
                                    <th class="px-8 py-6 text-left text-xs font-medium text-white uppercase tracking-wider w-80">
                                        Email
                                    </th>
                                    <th class="px-8 py-6 text-left text-xs font-medium text-white uppercase tracking-wider w-64">
                                        Alamat
                                    </th>
                                </tr>
                            </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($teachers as $teacher)
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-6 text-center">
                                        <div class="text-sm font-bold text-gray-900">
                                            {{ $teacher->id }}
                                        </div>
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $teacher->nama }}
                                        </div>
                                    </td>
                                    <td class="px-8 py-6 text-center">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $teacher->subject->name ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-6 text-center">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            {{ $teacher->phone_number ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="text-sm text-gray-900 truncate">
                                            {{ $teacher->email }}
                                        </div>
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="text-sm text-gray-900">
                                            {{ $teacher->alamat }}
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center space-y-4">
                                            <svg class="w-16 h-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                            </svg>
                                            <div class="text-lg font-medium text-gray-500">
                                                @if(request('search'))
                                                    Tidak ada guru yang ditemukan untuk pencarian "{{ request('search') }}"
                                                @else
                                                    Tidak ada data guru yang tersedia
                                                @endif
                                            </div>
                                            @if(request('search'))
                                                <a href="{{ route('teachers.index') }}" 
                                                   class="inline-flex items-center px-4 py-2 bg-indigo-500 text-white text-sm font-medium rounded-lg hover:bg-indigo-600 transition duration-150 ease-in-out">
                                                    Lihat Semua Guru
                                                </a>
                                            @endif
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
    </div>
</x-layout>
