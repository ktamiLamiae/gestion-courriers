<x-app-layout>
    <div class="row align-items-center mb-2">
        <div class="col">
            <h4 class="page-title">Add Users</h4>
        </div>
        <div class="col-auto">
            <span class="text-muted">
                <a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a> /
                <a href="{{ route('users.index') }}" class="text-decoration-none">Users</a> /
                Add Users
            </span>
        </div>
    </div>
    <x-alerts />
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Add User</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('users.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="last_name" name="last_name"
                                    placeholder="Enter last name" required value="{{ old('last_name') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="first_name" name="first_name"
                                    placeholder="Enter first name" required value="{{ old('first_name') }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="Enter email address" required value="{{ old('email') }}">
                        </div>

                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-select" id="role" name="role_id" required>
                                <option value="" disabled selected>Select a role</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}"
                                        {{ old('role_id') == $role->id ? 'selected' : '' }}>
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
                                        {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                        {{ $department->name }}</option>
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
                                        {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password"
                                placeholder="Enter password" required>
                        </div>

                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="confirm_password"
                                name="password_confirmation" placeholder="Re-enter password" required>
                        </div>

                        <div class="d-grid gap-2 col-3 mx-auto">
                            <button class="btn btn-primary" type="submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('role').addEventListener('change', function() {
            var role = this.value;
            var departmentSection = document.getElementById('department-section');
            var departmentField = document.getElementById('department');

            if (role == 1) { // Si le rôle est admin (ID 1)
                departmentSection.style.display = 'none';
                departmentField.removeAttribute('required'); // Retirer l'attribut 'required'
            } else {
                departmentSection.style.display = 'block';
                departmentField.setAttribute('required', 'required'); // Ajouter l'attribut 'required'
            }
        });
    </script>
</x-app-layout>
