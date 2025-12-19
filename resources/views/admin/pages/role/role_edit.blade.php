@include('admin.admin_header')

<div class="container-scroller">
    @include('admin.admin_navbar')
    <div class="container-fluid page-body-wrapper">
        @include('admin.admin_slidebar')

        <div class="main-panel">
            <div class="content-wrapper">
                <div class="page-header">
                    <h3 class="page-title">Edit Role</h3>
                    <a href="{{ route('admin.role.view') }}" class="btn btn-primary btn-sm">Back to Roles</a>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="row">
                    <div class="col-md-6 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ route('admin.role.update', $role->id) }}" method="POST">
                                    @csrf
                                    <div class="form-group">
                                        <label for="name">Role Name</label>
                                        <input type="text" name="name" class="form-control"
                                            value="{{ $role->name }}" required>
                                    </div>
                                    <button type="submit" class="btn btn-outline-primary ">CANCEL</button>
                                    <button type="submit" class="btn px-4" 
                                    style="background:#cb9901;color:#fff;border-radius:8px;">Update</button>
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
