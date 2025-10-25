<!DOCTYPE html>
<!--
Template Name: NobleUI - Admin & Dashboard Template
Author: NobleUI
Website: https://www.nobleui.com
Contact: nobleui123@gmail.com
Purchase: https://1.envato.market/nobleui_admin
License: You must have a valid license purchased only from above link or https://themeforest.net/user/nobleui/portfolio/ in order to legally use the theme for your project.
-->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>NobleUI Responsive Bootstrap 4 Dashboard Template</title>
    <!-- core:css -->
    <link rel="stylesheet" href="{{ asset('adminAssets') }}/assets/vendors/core/core.css">
    <!-- endinject -->
    <!-- plugin css for this page -->
    <link rel="stylesheet" href="{{ asset('adminAssets') }}/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css">
    <!-- end plugin css for this page -->
    <!-- inject:css -->
    <link rel="stylesheet" href="{{ asset('adminAssets') }}/assets/fonts/feather-font/css/iconfont.css">
    <link rel="stylesheet" href="{{ asset('adminAssets') }}/assets/vendors/flag-icon-css/css/flag-icon.min.css">
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="{{ asset('adminAssets') }}/assets/css/demo_1/style.css">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="{{ asset('adminAssets') }}/assets/images/favicon.png" />

    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">



</head>
<body>
<div class="main-wrapper">

    <!-- partial:partials/_sidebar.html -->
  @include('admin.include.leftsidebar')
    <!-- partial -->

    <div class="page-wrapper">

        <!-- partial:partials/_navbar.html -->
        @include('admin.include.header')
        <!-- partial -->

        @yield('content')

        <!-- partial:partials/_footer.html -->
        @include('admin.include.footer')
        <!-- partial -->

    </div>
</div>

<!-- core:js -->
<script src="{{ asset('adminAssets') }}/assets/vendors/core/core.js"></script>
<!-- endinject -->
<!-- plugin js for this page -->
<script src="{{ asset('adminAssets') }}/assets/vendors/chartjs/Chart.min.js"></script>
<script src="{{ asset('adminAssets') }}/assets/vendors/jquery.flot/jquery.flot.js"></script>
<script src="{{ asset('adminAssets') }}/assets/vendors/jquery.flot/jquery.flot.resize.js"></script>
<script src="{{ asset('adminAssets') }}/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>
<script src="{{ asset('adminAssets') }}/assets/vendors/apexcharts/apexcharts.min.js"></script>
<script src="{{ asset('adminAssets') }}/assets/vendors/progressbar.js/progressbar.min.js"></script>
<!-- end plugin js for this page -->
<!-- inject:js -->
<script src="{{ asset('adminAssets') }}/assets/vendors/feather-icons/feather.min.js"></script>
<script src="{{ asset('adminAssets') }}/assets/js/template.js"></script>
<!-- endinject -->
<!-- custom js for this page -->
<script src="{{ asset('adminAssets') }}/assets/js/dashboard.js"></script>
<script src="{{ asset('adminAssets') }}/assets/js/datepicker.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>

@yield('footer_script')
<!-- end custom js for this page -->
</body>
</html>
