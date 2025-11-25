<aside class="bg-gray-800 text-white min-h-screen admin-sidebar border-r border-gray-700" style="width: 260px;">
    <div class="p-4">
        <!-- Logo & Brand -->
        <div class="flex items-center mb-8">
            <div class="bg-blue-600 rounded-lg p-2 mr-3">
                <i class="fas fa-graduation-cap text-white text-xl"></i>
            </div>
            <div>
                <h3 class="text-white font-bold">School Admin</h3>
                <p class="text-gray-400 text-xs">Management System</p>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="space-y-2">
            <!-- Main Dashboard -->
            <x-admin.sidelink 
                href="{{ route('admin.dashboard') }}" 
                icon="fas fa-home" 
                title="Dashboard" 
                :active="request()->routeIs('admin.dashboard')" 
            />
            
            <!-- Data Management Section -->
            <div class="mt-6 mb-3">
                <h6 class="text-gray-400 text-xs font-semibold uppercase tracking-wider px-3">Data Management</h6>
            </div>
            
            <x-admin.sidelink 
                href="{{ route('dashboard.students.index') }}" 
                icon="fas fa-user-graduate" 
                title="Students" 
                :active="request()->routeIs('dashboard.students.*')"
            />
            
            <x-admin.sidelink 
                href="{{ route('admin.teachers.index') }}" 
                icon="fas fa-chalkboard-teacher" 
                title="Teachers" 
                :active="request()->routeIs('admin.teachers.*')"
            />
            
            <x-admin.sidelink 
                href="{{ route('admin.classrooms.index') }}" 
                icon="fas fa-door-open" 
                title="Classrooms" 
                :active="request()->routeIs('admin.classrooms.*')"
            />
            
            <x-admin.sidelink 
                href="{{ route('admin.subjects.index') }}" 
                icon="fas fa-book-open" 
                title="Subjects" 
                :active="request()->routeIs('admin.subjects.*')"
            />
            
            <x-admin.sidelink 
                href="{{ route('admin.guardians.index') }}" 
                icon="fas fa-user-friends" 
                title="Guardians" 
                :active="request()->routeIs('admin.guardians.*')"
            />
            
            <!-- System Section -->
            <div class="mt-6 mb-3">
                <h6 class="text-gray-400 text-xs font-semibold uppercase tracking-wider px-3">System</h6>
            </div>
            
            <x-admin.sidelink 
                href="#" 
                icon="fas fa-cog" 
                title="Settings" 
            />
            
            <x-admin.sidelink 
                href="{{ route('home') }}" 
                icon="fas fa-external-link-alt" 
                title="Visit Site" 
            />
        </nav>
    </div>
</aside>