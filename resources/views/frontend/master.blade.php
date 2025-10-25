<!DOCTYPE html>
<html>

<head>
    <!-- Basic -->
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <!-- Site Metas -->
    <meta name="keywords" content="" />
    <meta name="description" content="" />
    <meta name="author" content="" />

    <title>TricomSMS</title>

    <!-- slider stylesheet -->
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.1.3/assets/owl.carousel.min.css" />

    <!-- bootstrap core css -->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontendAssets') }}/css/bootstrap.css" />

    <!-- fonts style -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,600,700&display=swap" rel="stylesheet">
    <!-- Custom styles for this template -->
    <link href="{{ asset('frontendAssets') }}/css/style.css" rel="stylesheet" />
    <!-- responsive style -->
    <link href="{{ asset('frontendAssets') }}/css/responsive.css" rel="stylesheet" />
</head>

<body>


@yield('content')

<script type="text/javascript" src="{{ asset('frontendAssets') }}/js/jquery-3.4.1.min.js"></script>
<script type="text/javascript" src="{{ asset('frontendAssets') }}/js/bootstrap.js"></script>
<script type="text/javascript" src="{{ asset('frontendAssets') }}/js/custom.js"></script>

<script>

    $(document).ready(function() {
        $('.product-details-toggle').click(function() {
            $(this).text(function(i, text) {
                return text === "Read More" ? "Hide Details" : "Read More";
            });
        });
    });
</script>

<script>

    $(document).ready(function() {
        $('.two-product-details-toggle').click(function() {
            $(this).text(function(i, text) {
                return text === "Read More" ? "Hide Details" : "Read More";
            });
        });
    });
</script>
<script>

    $(document).ready(function() {
        $('.three-product-details-toggle').click(function() {
            $(this).text(function(i, text) {
                return text === "Read More" ? "Hide Details" : "Read More";
            });
        });
    });
</script>

</body>

</html>
