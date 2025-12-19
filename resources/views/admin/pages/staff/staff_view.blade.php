@include('admin.admin_header')

<div class="container-scroller">
    @include('admin.admin_navbar')

    <div class="container-fluid page-body-wrapper">
        @include('admin.admin_slidebar')

        <div class="main-panel">
            <div class="content-wrapper">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="mb-0">Staff List</h4>

                    <a href="{{ route('staff.create') }}" class="btn btn-warning">
                        Add New Staff
                    </a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <table class="table table-bordered table-striped table-hover text-center align-middle">
                    <thead class="table-warning">
                        <tr>
                            <th>Photo</th>
                            <th>Action</th>
                            <th>S.No</th>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Employee Code</th>
                            <th>Location</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Designation</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($staffs as $key => $staff)
                        <tr>
                            <td>
                                @if($staff->image && Storage::disk('public')->exists($staff->image))
                                    <img src="{{ asset('storage/' . $staff->image) }}" alt="{{ $staff->name }}" 
                                        width="40" height="40" class="rounded-circle">
                                @else
                                    <img src="{{ asset('admin/assets/images/faces/default.jpg') }}" alt="Default Image" 
                                        width="40" height="40" class="rounded-circle">
                                @endif
                            </td>
                            {{-- <td> --}}
                            <!-- Edit -->
                               <td>
                                <!-- Edit -->
                                <a href="{{ route('staff.edit', $staff->id) }}"
                                class="me-2 text-success">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>

                                <!-- Delete -->
                                <form action="{{ route('staff.delete', $staff->id) }}"
                                    method="POST"
                                    style="display:inline-block"
                                    onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="border-0 bg-transparent text-danger">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $staff->name }}</td>
                            <td>{{ $staff->role->name ?? 'N/A' }}</td>
                            <td>{{ $staff->employee_code }}</td>
                            <td>{{ $staff->location }}</td>
                            <td>{{ $staff->email }}</td>
                            <td>{{ $staff->phone }}</td>
                            <td>{{ $staff->designation }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-danger">No staff found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

            </div> <!-- content-wrapper -->
        </div> <!-- main-panel -->
    </div> <!-- page-body-wrapper -->
</div> <!-- container-scroller -->

@include('admin.admin_footer')
