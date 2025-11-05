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
                                <a href="{{ route('subjects.index') }}" class="text-gray-300 hover:text-blue-400">Subjects</a>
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
                <h1 class="text-xl font-semibold text-white sm:text-2xl">Add New Subject</h1>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto p-4">
        <div class="bg-gray-800 rounded-lg shadow-xl">
            <div class="p-6 border-b border-gray-700">
                <h3 class="text-lg font-medium text-white">Subject Information</h3>
                <p class="mt-1 text-sm text-gray-400">Fill in the subject details below.</p>
            </div>
            
            <form action="{{ route('subjects.store') }}" method="POST" class="p-6 space-y-6">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Subject Name -->
                    <div>
                        <label for="subject_name" class="block text-sm font-medium text-gray-300 mb-2">
                            Subject Name <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="subject_name" id="subject_name" value="{{ old('subject_name') }}" 
                            class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 placeholder-gray-400" 
                            placeholder="Enter subject name (e.g., Mathematics)" required>
                        @error('subject_name')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Subject Code -->
                    <div>
                        <label for="subject_code" class="block text-sm font-medium text-gray-300 mb-2">
                            Subject Code
                        </label>
                        <input type="text" name="subject_code" id="subject_code" value="{{ old('subject_code') }}" 
                            class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 placeholder-gray-400" 
                            placeholder="Enter subject code (e.g., MATH101)">
                        @error('subject_code')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Credits -->
                    <div>
                        <label for="credits" class="block text-sm font-medium text-gray-300 mb-2">
                            Credits
                        </label>
                        <input type="number" name="credits" id="credits" value="{{ old('credits') }}" min="1" max="10"
                            class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 placeholder-gray-400" 
                            placeholder="Enter credit hours">
                        @error('credits')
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

                    <!-- Category -->
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-300 mb-2">
                            Category
                        </label>
                        <select name="category" id="category" 
                            class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                            <option value="">Select Category</option>
                            <option value="core" {{ old('category') == 'core' ? 'selected' : '' }}>Core Subject</option>
                            <option value="elective" {{ old('category') == 'elective' ? 'selected' : '' }}>Elective</option>
                            <option value="language" {{ old('category') == 'language' ? 'selected' : '' }}>Language</option>
                            <option value="science" {{ old('category') == 'science' ? 'selected' : '' }}>Science</option>
                            <option value="arts" {{ old('category') == 'arts' ? 'selected' : '' }}>Arts</option>
                            <option value="sports" {{ old('category') == 'sports' ? 'selected' : '' }}>Sports</option>
                        </select>
                        @error('category')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Duration (hours per week) -->
                    <div>
                        <label for="duration" class="block text-sm font-medium text-gray-300 mb-2">
                            Duration (Hours/Week)
                        </label>
                        <input type="number" name="duration" id="duration" value="{{ old('duration') }}" min="1" max="20"
                            class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 placeholder-gray-400" 
                            placeholder="Enter hours per week">
                        @error('duration')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-300 mb-2">
                        Description
                    </label>
                    <textarea name="description" id="description" rows="4" 
                        class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 placeholder-gray-400" 
                        placeholder="Enter subject description, learning objectives, or curriculum overview">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Prerequisites -->
                <div>
                    <label for="prerequisites" class="block text-sm font-medium text-gray-300 mb-2">
                        Prerequisites
                    </label>
                    <textarea name="prerequisites" id="prerequisites" rows="2" 
                        class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 placeholder-gray-400" 
                        placeholder="Enter any prerequisite subjects or requirements">{{ old('prerequisites') }}</textarea>
                    @error('prerequisites')
                        <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Teacher Assignment -->
                <div class="border-t border-gray-700 pt-6">
                    <h4 class="text-md font-medium text-gray-300 mb-4">Teacher Assignment</h4>
                    <div>
                        <label for="teachers" class="block text-sm font-medium text-gray-300 mb-2">
                            Assign Teachers (Optional)
                        </label>
                        <select name="teachers[]" id="teachers" multiple 
                            class="bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                            @if(isset($teachers))
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}" {{ in_array($teacher->id, old('teachers', [])) ? 'selected' : '' }}>
                                        {{ $teacher->teacher_name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                        <p class="mt-1 text-sm text-gray-400">Hold Ctrl (or Cmd) to select multiple teachers</p>
                        @error('teachers')
                            <p class="mt-1 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-700">
                    <a href="{{ route('subjects.index') }}" 
                        class="px-4 py-2 text-sm font-medium text-gray-300 bg-gray-700 border border-gray-600 rounded-lg hover:bg-gray-600 focus:ring-4 focus:ring-gray-800">
                        Cancel
                    </a>
                    <button type="submit" 
                        class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-800">
                        <i class="fas fa-save w-4 h-4 mr-2"></i>
                        Save Subject
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-admin.layout>