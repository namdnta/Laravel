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
                                <a href="{{ route('classrooms.index') }}" class="text-gray-300 hover:text-blue-400">Classrooms</a>
                            </div>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-gray-400 mx-1"></i>
                                <span class="text-gray-400">Create</span>
                            </div>
                        </li>
                    </ol>
                </nav>
                <h1 class="text-xl font-semibold text-white sm:text-2xl">Add New Classroom</h1>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto p-4">
        <div class="bg-gray-800 rounded-lg shadow-xl">
            <div class="p-6 border-b border-gray-700">
                <h3 class="text-lg font-medium text-white">Classroom Information</h3>
                <p class="mt-1 text-sm text-gray-400">Fill in the classroom details below.</p>
            </div>
            
            <form action="{{ route('classrooms.store') }}" method="POST" class="p-6 space-y-6">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Classroom Name -->
                    <div>
                        <label for="classroom_name" class="block text-sm font-medium text-gray-300 mb-2">
                            Classroom Name <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="classroom_name" id="classroom_name" value="{{ old('classroom_name') }}" 
                            class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 placeholder-gray-400" 
                            placeholder="Enter classroom name (e.g., Class 10A)" required>
                        @error('classroom_name')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Grade Level -->
                    <div>
                        <label for="grade_level" class="block text-sm font-medium text-gray-300 mb-2">
                            Grade Level
                        </label>
                        <select name="grade_level" id="grade_level" 
                            class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                            <option value="">Select Grade Level</option>
                            <option value="1" {{ old('grade_level') == '1' ? 'selected' : '' }}>Grade 1</option>
                            <option value="2" {{ old('grade_level') == '2' ? 'selected' : '' }}>Grade 2</option>
                            <option value="3" {{ old('grade_level') == '3' ? 'selected' : '' }}>Grade 3</option>
                            <option value="4" {{ old('grade_level') == '4' ? 'selected' : '' }}>Grade 4</option>
                            <option value="5" {{ old('grade_level') == '5' ? 'selected' : '' }}>Grade 5</option>
                            <option value="6" {{ old('grade_level') == '6' ? 'selected' : '' }}>Grade 6</option>
                            <option value="7" {{ old('grade_level') == '7' ? 'selected' : '' }}>Grade 7</option>
                            <option value="8" {{ old('grade_level') == '8' ? 'selected' : '' }}>Grade 8</option>
                            <option value="9" {{ old('grade_level') == '9' ? 'selected' : '' }}>Grade 9</option>
                            <option value="10" {{ old('grade_level') == '10' ? 'selected' : '' }}>Grade 10</option>
                            <option value="11" {{ old('grade_level') == '11' ? 'selected' : '' }}>Grade 11</option>
                            <option value="12" {{ old('grade_level') == '12' ? 'selected' : '' }}>Grade 12</option>
                        </select>
                        @error('grade_level')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Capacity -->
                    <div>
                        <label for="capacity" class="block text-sm font-medium text-gray-300 mb-2">
                            Capacity
                        </label>
                        <input type="number" name="capacity" id="capacity" value="{{ old('capacity') }}" min="1" max="50"
                            class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 placeholder-gray-400" 
                            placeholder="Enter maximum capacity">
                        @error('capacity')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Location -->
                    <div>
                        <label for="location" class="block text-sm font-medium text-gray-300 mb-2">
                            Location
                        </label>
                        <input type="text" name="location" id="location" value="{{ old('location') }}" 
                            class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 placeholder-gray-400" 
                            placeholder="Enter location (e.g., Building A, Floor 2)">
                        @error('location')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Academic Year -->
                    <div>
                        <label for="academic_year" class="block text-sm font-medium text-gray-300 mb-2">
                            Academic Year
                        </label>
                        <input type="text" name="academic_year" id="academic_year" value="{{ old('academic_year', date('Y') . '/' . (date('Y') + 1)) }}" 
                            class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 placeholder-gray-400" 
                            placeholder="Enter academic year (e.g., 2024/2025)">
                        @error('academic_year')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-300 mb-2">
                            Status
                        </label>
                        <select name="status" id="status" 
                            class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                            <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-300 mb-2">
                        Description
                    </label>
                    <textarea name="description" id="description" rows="3" 
                        class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 placeholder-gray-400" 
                        placeholder="Enter classroom description or additional notes">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Facilities -->
                <div class="border-t border-gray-700 pt-6">
                    <h4 class="text-md font-medium text-gray-300 mb-4">Facilities & Equipment</h4>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="flex items-center">
                            <input type="checkbox" name="facilities[]" value="projector" id="projector" 
                                class="w-4 h-4 text-blue-600 bg-gray-700 border-gray-600 rounded focus:ring-blue-500 focus:ring-2"
                                {{ in_array('projector', old('facilities', [])) ? 'checked' : '' }}>
                            <label for="projector" class="ml-2 text-sm text-gray-300">Projector</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" name="facilities[]" value="whiteboard" id="whiteboard" 
                                class="w-4 h-4 text-blue-600 bg-gray-700 border-gray-600 rounded focus:ring-blue-500 focus:ring-2"
                                {{ in_array('whiteboard', old('facilities', [])) ? 'checked' : '' }}>
                            <label for="whiteboard" class="ml-2 text-sm text-gray-300">Whiteboard</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" name="facilities[]" value="computer" id="computer" 
                                class="w-4 h-4 text-blue-600 bg-gray-700 border-gray-600 rounded focus:ring-blue-500 focus:ring-2"
                                {{ in_array('computer', old('facilities', [])) ? 'checked' : '' }}>
                            <label for="computer" class="ml-2 text-sm text-gray-300">Computer</label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" name="facilities[]" value="ac" id="ac" 
                                class="w-4 h-4 text-blue-600 bg-gray-700 border-gray-600 rounded focus:ring-blue-500 focus:ring-2"
                                {{ in_array('ac', old('facilities', [])) ? 'checked' : '' }}>
                            <label for="ac" class="ml-2 text-sm text-gray-300">Air Conditioning</label>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-700">
                    <a href="{{ route('classrooms.index') }}" 
                        class="px-4 py-2 text-sm font-medium text-gray-300 bg-gray-700 border border-gray-600 rounded-lg hover:bg-gray-600 focus:ring-4 focus:ring-gray-800">
                        Cancel
                    </a>
                    <button type="submit" 
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-800">
                        <i class="fas fa-save w-4 h-4 mr-2"></i>
                        Save Classroom
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin.layout>