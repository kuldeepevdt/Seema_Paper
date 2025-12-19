<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Purple Admin</title>

    <!-- plugins:css -->
    <link rel="stylesheet" href="../../assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="../../assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="../../assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="../../assets/vendors/font-awesome/css/font-awesome.min.css">

    <!-- Layout styles -->
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link rel="shortcut icon" href="../../assets/images/favicon.png" />
</head>

<body>
    <div class="container-scroller">

        <div class="container-fluid page-body-wrapper">

            <div class="main-panel">
                <!-- ⭐ center ke liye change -->
                <div class="content-wrapper d-flex align-items-center min-vh-100">
                    <div class="container">
                        <div class="row justify-content-center align-items-center">
                            <div class="col-md-4 grid-margin stretch-card">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title text-center mb-4">Loginss</h4>

                                        <form class="forms-sample" action="{{ route('login.admin') }}" method="POST">
                                            @csrf
                                            <div class="form-group">
                                                <label>Email address</label>
                                                <input type="email" class="form-control" placeholder="Email"
                                                    name="email">
                                            </div>

                                            <div class="form-group">
                                                <label>Password</label>
                                                <input type="password" class="form-control" placeholder="Password"
                                                    name="password">
                                            </div>

                                            <div class="form-check form-check-flat form-check-primary mb-3">
                                                <label class="form-check-label">
                                                    <input type="checkbox" class="form-check-input"> Remember me
                                                </label>
                                            </div>

                                            <button type="submit" class="btn btn-gradient-primary w-100 mb-2">
                                                Login
                                            </button>
                                            <button type="button" class="btn btn-light w-100">
                                                Cancel
                                            </button>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- content-wrapper ends -->

            </div>
        </div>
    </div>

    <!-- plugins:js -->
    <script src="../../assets/vendors/js/vendor.bundle.base.js"></script>
    <script src="../../assets/js/off-canvas.js"></script>
    <script src="../../assets/js/misc.js"></script>
</body>

</html>
