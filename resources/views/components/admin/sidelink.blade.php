<a href="{{ $href }}" 
   class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all duration-200 group {{ $active ?? false ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
    <i class="{{ $icon }} w-5 h-5 mr-3 {{ $active ?? false ? 'text-white' : 'text-gray-400 group-hover:text-white' }}"></i>
    <span>{{ $title }}</span>
</a>