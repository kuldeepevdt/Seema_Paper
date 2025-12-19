@include('admin.admin_header')
<div class="container-scroller">
    @include('admin.admin_navbar')
    <div class="container-fluid page-body-wrapper">
        @include('admin.admin_slidebar')
        <div class="main-panel">
            <div class="content-wrapper">
                <div class="page-header">
                    {{-- <h3 class="page-title">Role </h3> --}}
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">Role</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Add Role</li>
                        </ol>
                    </nav>
                </div>
                <div class="row">
                    <div class="col-lg-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Create New Role</h4>
                                </p>
                                <form action="{{ route('admin.role.store') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <input type="text" name="name" class="form-control" id="roleName"
                                            placeholder=" Role Name" required>
                                        @error('name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <button type="submit" class="btn btn-outline-primary ">CANCEL</button>
                                    <button type="submit" class="btn btn-primary mx-3">CREATE</button>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@include('admin.admin_footer')
