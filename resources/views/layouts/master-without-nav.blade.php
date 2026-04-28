<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">

    <title> @yield('title') | SIBADRA</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="SIBADRA | Dinas Kesehatan Kota Sukabumi" name="description">
    <meta name="keywords" content="SIBADRA | Dinas Kesehatan Kota Sukabumi">
    <meta content="" name="Dinkes Kota Sukabumi">
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{URL::asset('assets/images/favicon.ico')}}">

    @include('layouts.head-css')
</head>
@yield('body')

<!-- Start content -->
@yield('content')
<!-- content -->

@include('layouts.vendor-scripts')

</body>

</html>
