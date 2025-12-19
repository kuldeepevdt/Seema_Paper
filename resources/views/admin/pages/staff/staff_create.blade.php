@include('admin.admin_header')

<div class="container-scroller">
    @include('admin.admin_navbar')

    <div class="container-fluid page-body-wrapper">
        @include('admin.admin_slidebar')

        <div class="main-panel">
            <div class="content-wrapper">

                <!-- Page Title -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold mb-0">Create Staff</h3>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-body">

                        <form method="POST" action="{{ route('staff.save') }}" enctype="multipart/form-data">
                            @csrf
                            <!-- Upload Section -->
                            <div class="bg-light p-4 rounded mb-4">
                                <div class="d-flex align-items-center">
                                    <img id="previewImage"
                                         src="https://via.placeholder.com/100"
                                         class="rounded-circle"
                                         width="100" height="100"
                                         style="object-fit: cover; border:3px solid #e7e7e7;">

                                    <div class="ms-4">
                                        <label class="btn btn-outline-secondary btn-sm">
                                            Upload New Photo <i class="bi bi-camera"></i>
                                            <input type="file" name="image" id="imageInput" hidden accept="image/*">
                                        </label>
                                        <p class="text-muted small mb-0">
                                            Maximum file size: 500 KB / Format: jpg & png
                                        </p>
                                    </div>
                                </div>
                            </div>


                            <!-- Form Fields -->
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Employee Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="name" placeholder="Enter Name">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Employee Code</label>
                                    <input type="text" 
                                           class="form-control @error('employee_code') is-invalid @enderror" 
                                           name="employee_code" 
                                           placeholder="Enter Code" 
                                           value="{{ old('employee_code') }}">
                                    @error('employee_code')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Employee Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" name="email" placeholder="Enter Email">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Employee Phone No</label>
                                    <input type="text" class="form-control" name="phone" placeholder="Enter Phone">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Date of Birth</label>
                                    <input type="date" name="dob" class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Marriage Anniversary Date</label>
                                    <input type="date" name="anniversary_date" class="form-control">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Location</label>
                                    <input type="text" name="location" class="form-control" placeholder="Enter Location">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Total Year of Experience</label>
                                    <input type="number" name="experience" class="form-control" placeholder="Enter Experience">
                                </div>

                                {{-- <div class="col-md-6">
                                    <label class="form-label fw-bold">Role <span class="text-danger">*</span></label>
                                    <select name="role_id" class="form-select">
                                        <option value="">Select Role</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                </div> --}}
                                <label class="form-label fw-bold">Role <span class="text-danger">*</span></label>
                                <select name="role_id" class="form-select">
                                    <option value="">Select Role</option>
                                    @foreach($roles as $role)
                                        @if($role->name != 'Super Admin') {{-- Skip Super Admin --}}
                                            <option value="{{ $role->id }}">{{ $role->name }}</option>
                                        @endif
                                    @endforeach
                                </select>


                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Designation</label>
                                    <input type="text" name="designation" class="form-control" placeholder="Enter Designation">
                                </div>

                            </div>

                            <!-- Submit -->
                            <div class="text-end mt-4">
                                <button type="submit" class="btn px-4" 
                                    style="background:#cb9901;color:#fff;border-radius:8px;">
                                    Submit
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('imageInput').addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (file) document.getElementById('previewImage').src = URL.createObjectURL(file);
});
</script>

@include('admin.admin_footer')
