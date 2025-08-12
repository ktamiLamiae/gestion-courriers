<x-app-layout>
    <div class="row align-items-center mb-4 d-flex justify-content-between">
        <div class="col">
            <h4 class="page-title">List of Users</h4>
        </div>
        <div class="col-auto">
            <a href="{{ route('users.create') }}" class="btn btn-sm btn-primary d-flex align-items-center" title="Add New User">
                <i class="la la-plus-circle" style="font-size: 22px;"></i>
                <span class="ms-2">Add Users</span>
            </a>
        </div>
    </div>
    <x-alerts />
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Users</h5>
                    <form action="{{ route('users.index') }}" method="GET" class="d-flex align-items-center">
                        <select name="role" class="form-select me-2" style="width: 150px; height: 35px;">
                            <option value="">All Roles</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}" {{ request('role') == $role->id ? 'selected' : '' }}>
                                    <i class="la la-id-card"></i> {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                        <select name="department" class="form-select me-2" style="width: 150px; height: 35px;">
                            <option value="">All Departments</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" {{ request('department') == $department->id ? 'selected' : '' }}>
                                    <i class="la la-building"></i> {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                        <input type="text" name="search" class="form-control me-2" placeholder="Search by name or email" value="{{ request('search') }}" style="width: 250px; height: 35px;">
                        <button type="submit" class="btn btn-sm btn-light text-primary d-flex align-items-center" data-bs-toggle="tooltip" data-bs-placement="top" title="Filter">
                            <i class="la la-filter" style="font-size: 22px;"></i>
                        </button>
                        <a href="{{ route('users.index') }}" class="btn btn-sm btn-light text-secondary ms-2 d-flex align-items-center" data-bs-toggle="tooltip" data-bs-placement="top" title="Reset Filters">
                            <i class="la la-undo" style="font-size: 22px;"></i>
                        </a>
                    </form>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Role</th>
                                    <th scope="col">Department</th>
                                    <th scope="col">Last Login</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $user)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->role->name ?? 'N/A' }}</td>
                                        <td>{{ $user->department->name ?? 'N/A' }}</td>
                                        <td>{{ $user->last_login_at ? $user->last_login_at->format('d/m/Y H:i') : 'Never' }}</td>
                                        <td>
                                            <div class="button-container">
                                                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-light text-warning" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit User">
                                                    <i class="la la-edit" style="font-size: 22px;"></i>
                                                </a>
                                                <form action="{{ route('users.destroy', $user) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('Are you sure?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-light text-danger" data-bs-toggle="tooltip" data-bs-placement="top" title="Delete User">
                                                        <i class="la la-trash" style="font-size: 22px;"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No users found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $users->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
