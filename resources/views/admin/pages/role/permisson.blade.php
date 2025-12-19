@include('admin.admin_header')

<div class="container-scroller">
    @include('admin.admin_navbar')
    <div class="container-fluid page-body-wrapper">
        @include('admin.admin_slidebar')

        <div class="main-panel">
            <div class="content-wrapper">

                <div class="page-header">
                    <h3 class="page-title">Permissions</h3>
                </div>

                <div class="row">
                    <div class="col-lg-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">

                                <div class="d-flex justify-content-between mb-3">
                                    <h4 class="card-title">Assign Permissions for <span class="fw-bold">{{ $role->name }}</span></h4>
                                    <button type="submit" form="permissionForm" class="btn btn-warning btn-sm">
                                        Assign Permission
                                    </button>
                                </div>

                                <form method="POST" id="permissionForm" action="{{ route('roles.permission.store', $role->id) }}">
                                    @csrf
                                    <div class="table-responsive">
                                        <table class="table table-bordered text-center">
                                            <thead style="background:#ffe2a6">
                                                <tr>
                                                    <th>Module</th>
                                                    <th>View</th>
                                                    <th>Create</th>
                                                    <th>Edit</th>
                                                    <th>Delete</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                @foreach($permissions as $modulePermissions)
                                                    <tr>
                                                        <td class="fw-bold">{{ $modulePermissions->module }}</td>

                                                        @foreach(['view','create','edit','delete'] as $action)
                                                            @php
                                                                $perm = $modulePermissions->firstWhere('action', $action);
                                                            @endphp
                                                            <td>
                                                                @if($perm)
                                                                    <input type="checkbox"
                                                                           name="permissions[]"
                                                                           value="{{ $perm->id }}"
                                                                           data-action="{{ $action }}"
                                                                           @checked(in_array($perm->id, $rolePermissions ?? []))>
                                                                @endif
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach

                                            </tbody>
                                        </table>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('table tbody tr').forEach(row => {

        const viewCheckbox = row.querySelector('input[data-action="view"]');
        const otherCheckboxes = row.querySelectorAll(
            'input[data-action="create"], input[data-action="edit"], input[data-action="delete"]'
        );

        // Initialize: if View unchecked → disable others
        if(!viewCheckbox.checked){
            otherCheckboxes.forEach(cb => cb.disabled = true);
        }

        // Toggle based on View checkbox
        viewCheckbox.addEventListener('change', function () {
            if (this.checked) {
                otherCheckboxes.forEach(cb => cb.disabled = false);
            } else {
                otherCheckboxes.forEach(cb => cb.disabled = true);
            }
        });

        // Manual ticks allowed
        otherCheckboxes.forEach(cb => {
            cb.addEventListener('change', function () {
                // ticks remain until user manually unticks
            });
        });

    });
});
</script>

@include('admin.admin_footer')
