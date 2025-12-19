@include('admin.admin_header')
<div class="container-scroller">
    @include('admin.admin_navbar')
    <div class="container-fluid page-body-wrapper">
        @include('admin.admin_slidebar')
        <div class="main-panel">
            <div class="content-wrapper">
                <div class="page-header">
                    <h3 class="page-title">Role </h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <a href="{{ route('admin.role.create') }}" class="btn btn-warning">Add New Role</a>
                        </ol>
                    </nav>
                </div>

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="row">
                    <div class="col-lg-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Role</h4>
                                </p>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>S.No</th>
                                            <th>Action</th>
                                            <th>Role</th>
                                            <th>Created At</th>
                                            <th>Created By</th>
                                            <th>Update At</th>
                                            {{-- <th>Action</th> --}}
                                        </tr>
                                    </thead>
                                    @foreach ($roles as $key => $item)
                                    <tr>

                                    
                                        <td>{{ $key + 1 }}</td>
                                       <td>
                                    <!-- Permission -->
                                   <a href="{{ route('roles.permission', $item->id) }}" 
                                            class="me-2 text-primary" 
                                            title="Permission">
                                            <i class="bi bi-person-badge" style="font-size:20px;"></i>

                                            </a>

                                      <!-- Edit/Delete buttons -->
                                    @if($item->name != 'Super Admin')
                                    
                                    <!-- Edit -->
                                    <a href="{{ route('admin.role.edit', $item->id) }}" class="me-2 text-success" title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <!-- Delete -->
                                    <form action="{{ route('admin.role.destroy', $item->id) }}" 
                                        method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                onclick="return confirm('Are you sure you want to delete this role?')" 
                                                class="border-0 bg-transparent text-danger" 
                                                title="Delete">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
  
                                    @endif
        


                                </td>

                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->created_at }}</td>
                                       <td>
                                            @if($item->name == 'Super Admin')
                                                {{-- blank or custom text --}}
                                                --
                                            @else
                                                {{ $item->created_byy }}
                                            @endif
                                        </td>

                                        <td>{{ $item->updated_at }}</td>
                                        {{-- <td>
                                            <a href="{{ route('admin.role.edit', $item->id) }}"
                                                class="btn btn-success btn-sm">Edit</a>
                                            <form action="{{ route('admin.role.destroy', $item->id) }}" method="POST"
                                                style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure you want to delete this role?')">Delete</button>
                                            </form>
                                        </td> --}}
                                        </tr>
                                    @endforeach

                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@include('admin.admin_footer')
