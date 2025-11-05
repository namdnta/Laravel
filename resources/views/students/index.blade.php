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
                        Data Siswa
                    </h1>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                        Kelola data siswa dengan mudah dan efisien
                    </p>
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
                                        Grade
                                    </th>
                                    <th class="px-8 py-6 text-left text-xs font-medium text-white uppercase tracking-wider w-40">
                                        Jenis Kelamin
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
                            @foreach($students as $student)
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-6 text-center">
                                        <div class="text-sm font-bold text-gray-900">
                                            {{ $student->id }}
                                        </div>
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $student->nama }}
                                        </div>
                                    </td>
                                    <td class="px-8 py-6 text-center">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $student->classroom->name ?? 'No Class' }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-6 text-center">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $student->jenis_kelamin === 'Laki-laki' ? 'bg-blue-100 text-blue-800' : 'bg-pink-100 text-pink-800' }}">
                                            {{ $student->jenis_kelamin }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="text-sm text-gray-900 truncate">
                                            {{ $student->email }}
                                        </div>
                                    </td>
                                    <td class="px-8 py-6">
                                        <div class="text-sm text-gray-900">
                                            {{ $student->alamat }}
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-layout>