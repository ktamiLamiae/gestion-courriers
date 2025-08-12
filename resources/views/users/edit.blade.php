<x-app-layout>
    <div class="container-fluid">
        <div class="row align-items-center mb-4">
            <div class="col">
                <h4 class="page-title">Edit User</h4>
            </div>
            <div class="col-auto">
                <span class="text-muted">
                    <a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a> /
                    <a href="{{ route('users.index') }}" class="text-decoration-none">Users</a> /
                    Edit User
                </span>
            </div>
        </div>
        <x-alerts />
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Edit User</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('users.update', $user->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="last_name" class="form-label">Last Name</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name"
                                        placeholder="Enter last name" required
                                        value="{{ old('last_name', $last_name) }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="first_name" class="form-label">First Name</label>
                                    <input type="text" class="form-control" id="first_name" name="first_name"
                                        placeholder="Enter first name" required
                                        value="{{ old('first_name', $first_name) }}">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="Enter email address" required value="{{ old('email', $user->email) }}">
                            </div>
                            <div class="mb-3">
                                <label for="role" class="form-label">Role</label>
                                <select class="form-select" id="role" name="role_id" required>
                                    <option value="" disabled selected>Select a role</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}"
                                            {{ old('role_id', $user->role_id) == $role->id ? 'selected' : '' }}>
                                            {{ $role->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            {{-- <div class="mb-3" id="department-section" style="display: none;">
                                <label for="department" class="form-label">Department</label>
                                <select class="form-select" id="department" name="department_id" required>
                                    <option value="" disabled selected>Select a department</option>
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}"
                                            {{ old('department_id', $user->department_id) == $department->id ? 'selected' : '' }}>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div> --}}
                            @if (auth()->user()->role->name === 'agent')
                                <input type="hidden" name="department_id" value="{{ auth()->user()->department_id }}">
                            @else
                                <div class="mb-3" id="department-section" style="display: none;">
                                    <label for="department" class="form-label">Department</label>
                                    <select class="form-select" id="department" name="department_id" required>
                                        <option value="" disabled selected>Select a department</option>
                                        @foreach ($departments as $department)
                                            <option value="{{ $department->id }}"
                                                {{ old('department_id', $user->department_id) == $department->id ? 'selected' : '' }}>
                                                {{ $department->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password"
                                    placeholder="Enter password">
                            </div>
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" id="confirm_password"
                                    name="password_confirmation" placeholder="Re-enter password">
                            </div>
                            <div class="d-grid gap-2 col-3 mx-auto">
                                <button class="btn btn-sm btn-primary" type="submit">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('role').addEventListener('change', function() {
            var role = this.value;
            var departmentSection = document.getElementById('department-section');

            if (role == 1) {
                departmentSection.style.display = 'none';
            } else {
                departmentSection.style.display = 'block';
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            var role = document.getElementById('role').value;
            var departmentSection = document.getElementById('department-section');
            if (role == 1) {
                departmentSection.style.display = 'none';
            } else {
                departmentSection.style.display = 'block';
            }
        });
    </script>
</x-app-layout>
