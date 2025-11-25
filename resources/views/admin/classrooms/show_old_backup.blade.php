<x-admin.layout>
    <div class="p-6">
        <!-- Header -->
        <div class="mb-6">
            <nav class="flex mb-4" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 text-sm font-medium">
                    <li class="inline-flex items-center">
                        <a href="{{ route('admin.dashboard') }}" class="text-gray-300 hover:text-blue-400">
                            <i class="fas fa-home me-2"></i>Dashboard
                        </a>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <a href="{{ route('admin.classrooms.index') }}" class="text-gray-300 hover:text-blue-400">Classrooms</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                            <span class="text-gray-400">{{ $classroom->classroom_name }}</span>
                        </div>
                    </li>
                </ol>
            </nav>
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h1 class="text-2xl font-bold text-white">{{ $title ?? 'Classroom Details' }}</h1>
                    <p class="text-gray-400">Detailed information about {{ $classroom->classroom_name }}</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.classrooms.edit', $classroom) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Edit
                    </a>
                    <a href="{{ route('admin.classrooms.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to List
                    </a>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Classroom Information -->
            <div class="col-lg-8">
                <div class="card bg-gray-800 border-gray-700">
                    <div class="card-header bg-gray-700 border-gray-600">
                        <h5 class="card-title text-white mb-0">
                            <i class="fas fa-info-circle me-2"></i>Classroom Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-gray-400">Classroom Name</label>
                                <p class="text-white h5">{{ $classroom->classroom_name }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-gray-400">Grade Level</label>
                                <p class="text-white">
                                    <span class="badge bg-info">Grade {{ $classroom->grade_level }}</span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-gray-400">Capacity</label>
                                <p class="text-white">{{ $classroom->capacity ?? 'Not specified' }} students</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-gray-400">Current Students</label>
                                <p class="text-white">
                                    <span class="badge bg-success">{{ $classroom->students->count() }}</span> 
                                    / {{ $classroom->capacity ?? '∞' }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-gray-400">Location</label>
                                <p class="text-white">{{ $classroom->location ?? 'Not specified' }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-gray-400">Status</label>
                                <p class="text-white">
                                    <span class="badge bg-success">Active</span>
                                </p>
                            </div>
                            @if($classroom->description)
                            <div class="col-12">
                                <label class="form-label text-gray-400">Description</label>
                                <p class="text-white">{{ $classroom->description }}</p>
                            </div>
                            @endif
                            <div class="col-md-6">
                                <label class="form-label text-gray-400">Created</label>
                                <p class="text-white">{{ $classroom->created_at->format('M d, Y') }}</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-gray-400">Last Updated</label>
                                <p class="text-white">{{ $classroom->updated_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="col-lg-4">
                <div class="card bg-gray-800 border-gray-700 mb-4">
                    <div class="card-header bg-gray-700 border-gray-600">
                        <h5 class="card-title text-white mb-0">
                            <i class="fas fa-chart-bar me-2"></i>Quick Stats
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-gray-400">Students Enrolled</span>
                            <span class="badge bg-primary fs-6">{{ $classroom->students->count() }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-gray-400">Capacity Utilization</span>
                            @if($classroom->capacity)
                            <span class="badge bg-info fs-6">{{ round(($classroom->students->count() / $classroom->capacity) * 100) }}%</span>
                            @else
                            <span class="badge bg-secondary fs-6">N/A</span>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-gray-400">Available Spots</span>
                            @if($classroom->capacity)
                            <span class="badge bg-success fs-6">{{ $classroom->capacity - $classroom->students->count() }}</span>
                            @else
                            <span class="badge bg-secondary fs-6">Unlimited</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Actions Card -->
                <div class="card bg-gray-800 border-gray-700">
                    <div class="card-header bg-gray-700 border-gray-600">
                        <h5 class="card-title text-white mb-0">
                            <i class="fas fa-cogs me-2"></i>Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('admin.classrooms.edit', $classroom) }}" class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i>Edit Classroom
                            </a>
                            <a href="{{ route('dashboard.students.index', ['classroom_id' => $classroom->id]) }}" class="btn btn-info">
                                <i class="fas fa-users me-2"></i>View Students
                            </a>
                            <!-- Delete function removed as classrooms are referenced by students -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Students List -->
        @if($classroom->students->count() > 0)
        <div class="card bg-gray-800 border-gray-700 mt-4">
            <div class="card-header bg-gray-700 border-gray-600">
                <h5 class="card-title text-white mb-0">
                    <i class="fas fa-users me-2"></i>Students in this Classroom
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-dark table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Gender</th>
                                <th>Guardian</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($classroom->students as $student)
                            <tr>
                                <td>{{ $student->nama }}</td>
                                <td>{{ $student->email }}</td>
                                <td>
                                    <span class="badge {{ $student->jenis_kelamin == 'Laki-laki' ? 'bg-primary' : 'bg-danger' }}">
                                        {{ $student->jenis_kelamin }}
                                    </span>
                                </td>
                                <td>{{ $student->guardian->guardian_name ?? 'No Guardian' }}</td>
                                <td>
                                    <a href="{{ route('dashboard.students.show', $student) }}" class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
</x-admin.layout>