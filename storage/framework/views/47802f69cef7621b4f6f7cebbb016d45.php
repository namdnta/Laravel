<nav class="bg-gray-800 border-b border-gray-700 px-4 py-3">
    <div class="flex items-center justify-between">
        <div class="flex items-center">
            <div class="flex items-center mr-6">
                <i class="fas fa-graduation-cap text-blue-400 text-2xl mr-3"></i>
                <h1 class="text-xl font-bold text-white">Admin Dashboard</h1>
            </div>
        </div>
        
        <div class="flex items-center space-x-4">
            <div class="relative">
                <button class="flex items-center text-gray-300 hover:text-white focus:outline-none" onclick="toggleDropdown()">
                    <i class="fas fa-user-circle text-2xl mr-2"></i>
                    <span class="font-medium">Admin</span>
                    <i class="fas fa-chevron-down ml-2"></i>
                </button>
                <div id="userDropdown" class="hidden absolute right-0 mt-2 w-48 bg-gray-800 rounded-md shadow-lg border border-gray-700 z-10">
                    <div class="py-1">
                        <a href="#" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white">
                            <i class="fas fa-user-cog mr-2 text-blue-400"></i>Profile
                        </a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white">
                            <i class="fas fa-cog mr-2 text-blue-400"></i>Settings
                        </a>
                        <hr class="border-gray-700 my-1">
                        <a href="<?php echo e(route('home')); ?>" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white">
                            <i class="fas fa-external-link-alt mr-2 text-green-400"></i>Visit Site
                        </a>
                        <a href="#" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700 hover:text-white">
                            <i class="fas fa-sign-out-alt mr-2 text-red-400"></i>Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<script>
function toggleDropdown() {
    const dropdown = document.getElementById('userDropdown');
    dropdown.classList.toggle('hidden');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('userDropdown');
    const button = event.target.closest('button');
    if (!button && !dropdown.contains(event.target)) {
        dropdown.classList.add('hidden');
    }
});
</script><?php /**PATH D:\Nandita Meddina\Sekul\Laravel\laravel-project\resources\views/components/admin/navbar.blade.php ENDPATH**/ ?>