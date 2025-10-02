<x-layout title="Kontak - Nandita Meddina">
    <div class="relative">
               
        <!-- Main card -->
        <div class="relative bg-white backdrop-blur-lg bg-opacity-95 overflow-hidden shadow-2xl rounded-3xl border border-gray-100 max-w-2xl mx-auto transform hover:scale-105 transition-all duration-300">
            <div class="px-8 py-12 sm:p-12">
                <!-- Header -->
                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-emerald-500 to-green-600 rounded-full mb-6 shadow-lg">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h1 class="text-4xl font-bold bg-gradient-to-r from-emerald-600 to-green-600 bg-clip-text text-transparent mb-4">Kontak Saya</h1>
                    <p class="text-xl text-gray-600">Jangan ragu untuk menghubungi saya melalui salah satu kontak di bawah ini:</p>
                </div>
                
                <!-- Contact Cards -->
                <div class="bg-gradient-to-br from-gray-50 to-emerald-50 rounded-2xl p-8 mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <svg class="w-6 h-6 text-emerald-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                        Informasi Kontak
                    </h2>
                    <div class="space-y-6">
                        <!-- Email -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-emerald-100 hover:shadow-md transition-all duration-300 group">
                            <div class="flex items-center">
                                <div class="bg-red-500 rounded-xl p-3 group-hover:bg-red-600 transition-colors duration-300">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900">Email</h3>
                                    <a href="mailto:{{ $email }}" class="text-red-600 hover:text-red-700 font-medium transition-colors duration-300">{{ $email }}</a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Phone -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-emerald-100 hover:shadow-md transition-all duration-300 group">
                            <div class="flex items-center">
                                <div class="bg-blue-500 rounded-xl p-3 group-hover:bg-blue-600 transition-colors duration-300">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900">Telepon</h3>
                                    <a href="tel:{{ $telepon }}" class="text-blue-600 hover:text-blue-700 font-medium transition-colors duration-300">{{ $telepon }}</a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- GitHub -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-emerald-100 hover:shadow-md transition-all duration-300 group">
                            <div class="flex items-center">
                                <div class="bg-gray-800 rounded-xl p-3 group-hover:bg-gray-900 transition-colors duration-300">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"></path>
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-semibold text-gray-900">GitHub</h3>
                                    <a href="https://github.com/namdnta" target="_blank" class="text-gray-700 hover:text-gray-900 font-medium transition-colors duration-300">github.com/namdnta</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
        
    </div>
</x-layout>