<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">

    <title> @yield('title')| SIBADRA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="SIBADRA | Dinas Kesehatan Kota Sukabumi" name="description">
    <meta name="keywords" content="SIBADRA | Dinas Kesehatan Kota Sukabumi">
    <meta content="" name="Dinkes Kota Sukabumi">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/logo-sm.png') }}">

    @include('layouts.head-css')
</head>

    <body data-sidebar="dark">
<!-- Begin page -->
<div id="layout-wrapper">

    @include('layouts.topbar')
    @include('layouts.sidebar')

    <!-- Begin page -->
    <div class="page-wrapper">

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">
                    @yield('content')
                </div>
                <!-- end container -->
            </div>
            <!-- end page content -->
            @include('layouts.footer')
        </div>
        <!-- end main content -->
    </div>
    <!-- END wrapper -->

    <!-- right sidebar file here  -->
    @include('layouts.right-sidebar')
    <!-- script file here -->
    @include('layouts.vendor-scripts')
    </body>

</html>
