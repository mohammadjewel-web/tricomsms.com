@extends('frontend.master')

@section('content')

    <div class="col-lg-2 col-sm-5">
        <!-- Button trigger modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content p-5">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Login Here</h5>
                        @if (session('resetsucces'))
                            <div class="alert alert-success">
                                {{ session('resetsucces') }}
                            </div>
                        @endif
                        @if (session('verify'))
                            <div class="alert alert-success">
                                {{ session('verify') }}
                            </div>
                        @endif
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form  action="{{ route('guest.login.req') }}" class="sign-form widget-form " method="post">
                            @csrf
                            <input class="form-control" type="email" name="email" placeholder="Enter Your Email.." required="">
                            <input class="form-control" type="password" name="password" placeholder="Enter Your Password">
                            <label style="margin-top : 17px" class="checkbox-inline mr-5"><input style="margin-right : 8px" type="checkbox" value="">Remember Me</label>
                            <a class="primary-color" href="{{ route('guest.pass.reset.req') }}"><u>Forgot password</u></a>
                            <input class="btn btn-primary btn-sm" type="submit" value="Login">
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="exampleModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content p-5">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Please Sign Up Here</h5>
                        @if (session('reqsend'))
                            <div class="alert alert-success">
                                {{ session('reqsend') }}
                            </div>
                        @endif
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('guest.store') }}" class="signup-form text-center" method="post">
                            @csrf
                            <input class="form-control" type="text" name="name" placeholder="Full Name">
                            <input class="form-control" type="email" name="email" placeholder="Enter Your Email.." required="">
                            <input class="form-control" type="password" name="password" placeholder="Enter Your Password">
                            <label style="margin-top : 17px" class="checkbox-inline"><input style="margin-right : 8px" type="checkbox" value="">I Agree</label>
                            <input style="margin-left : 8px" class="btn btn-primary btn-sm" type="submit" value="Register Now">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="hero_area">
        <!-- header section strats -->

        <header class="header_section">

            <div class="container-fluid">
                <nav class="navbar navbar-expand-lg custom_nav-container ">
                    <a class="navbar-brand" href="{{ route('home') }}">

              <img src="{{asset('form')}}/images/tricomlogo.png" alt="img" style="height: 100px;width: 114px;margin-left: 24px">

                    </a>
                    </a>
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="s-1"> </span>
                        <span class="s-2"> </span>
                        <span class="s-3"> </span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <div class="d-flex mx-auto flex-column flex-lg-row align-items-center">
                            <ul class="navbar-nav  ">
                                <li class="nav-item active">
                                    <a class="nav-link" href="{{ route('home') }}">Home <span class="sr-only">(current)</span></a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#about"> About</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#serviceid"> Services </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#contactLink">Contact Us</a>
                                </li>
                                <li class="nav-item active">
                                    <a class="nav-link" href="http://sms.tricomsms.com/">Login <span class="sr-only">(current)</span></a>
                                </li>
                                <!--<li class="nav-item">-->
                                <!--    {{session('Guest_login')}}-->
                                <!--    @auth('guestlogin')-->
                                <!--        <ul>-->
                                <!--            <li class="nav-item dropdown">-->
                                <!--                <a class="nav-link btn btn-primary dropdown-toggle" href="" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">-->
                                <!--                    {{ Auth::guard('guestlogin')->user()->name }}-->
                                <!--                </a>-->

                                <!--                <div class="dropdown-menu" style="background: white" aria-labelledby="dropdownMenuLink">-->
                                <!--                    <a  class="nav-link btn"  href="http://sms.tricomsms.com/">GO SMS</a>-->
                                <!--                    <a  class="nav-link btn"  href="{{ route('guest.logout') }}">Logout</a>-->
                                <!--                </div>-->
                                <!--            </li>-->
                                <!--        </ul>-->
                                <!--    @else-->
                                <!--        <ul>-->
                                <!--            <li class="nav-item dropdown">-->
                                <!--                <a class="nav-link btn btn-primary dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">-->
                                <!--                    Login-->
                                <!--                </a>-->

                                <!--                <div class="dropdown-menu" style="background:white; margin: 5px" aria-labelledby="dropdownMenuLink">-->
                                <!--                    <a data-toggle="modal" data-target="#exampleModal" class="nav-link btn btn-primary btn-round" style="margin: 3px" href="#">Log in</a>-->
                                <!--                    <a data-toggle="modal" data-target="#exampleModal2" class="nav-link btn btn-primary btn-round" style="margin: 3px" href="#">Register</a>-->
                                <!--                </div>-->
                                <!--            </li>-->
                                <!--        </ul>-->
                                <!--    @endauth-->
                                <!--</li>-->
                            </ul>
                        </div>

                        <div class="quote_btn-container ">
                            <a href="">
                                <img src="{{ asset('frontendAssets') }}/images/call.png" alt="">
                                <span>
                  Call : +880 1309-514133
                </span>
                            </a>
                            <form class="form-inline">
                                <button class="btn  my-2 my-sm-0 nav_search-btn" type="submit"></button>
                            </form>
                        </div>
                    </div>
                </nav>
            </div>
        </header>
        <!-- end header section -->
        <!-- slider section -->
        <section class=" slider_section ">
            <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-6 ">
                                    <div class="detail_box">
                                        <h1>
                                            SMS for making a bridge of relationships.
                                        </h1>
                                        <p>
                                            We build relationships for people
                                        </p>
                                        <div class="btn-box">
                                            <a href="" class="btn-1">
                                                Contact Us
                                            </a>
                                            <a href="" class="btn-2">
                                                Get A Quote
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="img-box">
                                        <img src="{{ asset('frontendAssets') }}/images/slider-img.png" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item ">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-6 ">
                                    <div class="detail_box">
                                        <h1>
                                            SMS for your growth
                                        </h1>
                                        <p>
                                            You can grow faster with the branding SMS
                                        </p>
                                        <div class="btn-box">
                                            <a href="" class="btn-1">
                                                Contact Us
                                            </a>
                                            <a href="" class="btn-2">
                                                Get A Quote
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="img-box">
                                        <img src="{{ asset('frontendAssets') }}/images/slider-img.png" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item ">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-6 ">
                                    <div class="detail_box">
                                        <h1>
                                            SMS for the best marketing
                                        </h1>
                                        <p>
                                            SMS texting is the effective marketing for informative world.
                                        </p>
                                        <div class="btn-box">
                                            <a href="" class="btn-1">
                                                Contact Us
                                            </a>
                                            <a href="" class="btn-2">
                                                Get A Quote
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="img-box">
                                        <img src="{{ asset('frontendAssets') }}/images/slider-img.png" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel_btn-container">
                    <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                        <span class="sr-only">Next</span>
                    </a>
                </div>
            </div>
        </section>
        <!-- end slider section -->
    </div>

    <!-- about section -->

    <section class="about_section ">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="img-box" style="text-align: center;">
            <img style="width: 50%" src="{{ asset('frontendAssets') }}/images/about-img2.png" alt="">
          </div>
        </div>
        
        <div class="col-md-12" style="text-align: center;">
          <div class="detail-box">
            <h2 style="color: #181867;     margin-bottom: 52px">
              <b>About Us</b>
            </h2>
            
            <div class="col-md-12 mb-4" id="serviceid">
                            <div class="card">
                                <div class="card-body" style="background-color: white">
                                    <div> <h5><b>Welcome to TricomSMS</b></h5><p>At TricomSMS, we are a one of bulk SMS service provider , empowering businesses to engage with their customers through effective mobile communication. With our robust platform and extensive network coverage, we enable businesses to reach their target audience quickly and reliably. 
With years of experience in the SMS industry, we have developed a deep understanding of our clients' needs and the evolving trends in bulk SMS service marketing. Our mission is to deliver exceptional SMS services that drive results and help businesses achieve their communication goals.</p></div>
                                    <a href="" class="btn btn-primary product-details-toggle" data-toggle="collapse" data-target="#product-details-">Read More</a>
                                    <div class="collapse product-details" id="product-details-">
                                        <div><p>

<p><h5>Our Commitment to Excellence</h5>
We understand the importance of flexibility and customization, so we offer tailored solutions to meet the unique requirements of businesses across industries.
  We take pride in offering a feature-rich platform that enables you to create engaging bulk SMS service campaigns. From personalized messages and dynamic content to advanced targeting options and automation, our platform equips you with the tools you need to deliver highly targeted and impactful SMS communications. We constantly innovate and stay ahead of industry trends to ensure that our clients have access to the latest bulk SMS service providing marketing strategies.</p>
  <p><h5>Data Security and Compliance</h5>
We understand the importance of data security and privacy compliance. As a bulk SMS service provider are committed to protecting the privacy of your customers and ensuring that your SMS campaigns comply with all relevant laws and guidelines. We prioritize data security and compliance with privacy regulations.
Our platform adheres to the highest industry standards to safeguard your data and protect your customers' privacy. As a bulk SMS service provider we provide secure data transmission, encryption, and strict access controls to ensure that your information is protected at all times. Our platform also helps you manage opt-ins, opt-outs, and regulatory compliance, making it easy for you to stay compliant with local regulations.
</p>
<p><h5>Exceptional Customer Support</h5>
Our platform is designed to handle opt-ins and opt-outs efficiently, giving you peace of mind and maintaining a positive relationship with your recipients.
As a bulk SMS service provider , we pride ourselves on delivering exceptional customer support to our clients. Our dedicated support team is available to assist you every step of the way, from initial setup to ongoing campaign management. Whether you have questions, need technical assistance, or require guidance on best practices, our friendly and knowledgeable team is here to help.
At TricomSMS, we believe in building strong relationships with our clients. Our dedicated customer support team is available to assist you with any questions, technical issues, or bulk SMS service campaign optimization strategies. We strive to deliver exceptional customer service, working collaboratively with you to ensure your bulk SMS service campaigns are successful and drive the desired outcomes for your business.
</p>
<p><h5>Affordable Pricing Options</h5>
As a bulk SMS service provider TricomSMS believe in providing cost-effective solutions without compromising on quality. Our pricing plans are designed to suit businesses of all sizes, whether you are a small startup or a large enterprise. We offer flexible pricing options, including pay-as-you-go and monthly subscriptions, to ensure that you have the freedom to scale your SMS campaigns based on your business needs.
</p>
<p>Get Started with TricomSMS</p>
<p>Ready to take your SMS marketing to the next level?</p>
We invite you to experience the power of SMS marketing with TricomSMS. Get in touch with us today to discuss your requirements, request a demo, or explore how our bulk SMS services can help you drive customer engagement and achieve your business objectives.
Contact us today to explore how TricomSMS can help you create engaging bulk SMS campaigns, reach your target audience, and achieve your business objectives. Let us be your partner in unlocking the power of SMS marketing for your success.

            </p></div>

                                    </div>
                                </div>
                            </div>
                        </div>
            
          </div>
        </div>
      </div>
    </div>
  </section>

    <!-- end about section -->


    <!-- service section -->
    <div class="heading_container"  style="margin-top: 20px; align-items: center; color: #0838c1">
        <h2 style="margin: 35px 0px">
            Our Services
        </h2>

    </div>
    <section class="service_section layout_padding">

        <div class="container-fluid">

            <div style="margin-top: -40px; margin-bottom: 40px">
                <h3>Retailer Packages</h3>
            </div>

            <div class="container">
                <div class="row">
                    @foreach ($services as $service)
                        <div class="col-md-3 mb-4" id="serviceid">
                            <div class="card">
                                <div class="card-body" style="background-color: #232326;">
                                    <div> {!! $service->shot_description !!}</div>
                                    <a href="" class="btn btn-primary product-details-toggle" data-toggle="collapse" data-target="#product-details-{{ $service->id }}">Read More</a>
                                    <div class="collapse product-details" id="product-details-{{ $service->id }}">
                                        <div> {!! $service->description !!}</div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
        <div class="container-fluid">
            <div class="heading_container"  style="margin: 40px 0px">
                <h3>Corporate Packages</h3>
            </div>

            <div class="container">
                <div class="row">
                    @foreach ($servicestwo as $servicetwo)
                        <div class="col-md-3 mb-4">
                            <div class="card">
                                <div class="card-body" style="background-color: #232326;">
                                    <div> {!! $servicetwo->shot_description !!}</div>
                                    <a href="#" class="btn btn-primary two-product-details-toggle" data-toggle="collapse" data-target="#twoproduct-details-{{ $servicetwo->id }}">Read More</a>
                                    <div class="collapse product-details" id="twoproduct-details-{{ $servicetwo->id }}">
                                        <div> {!! $servicetwo->description !!}</div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </section>
    <!-- end service section -->

    <!-- team section -->

    <section class="team_section layout_padding2-bottom">
        <div class="container">
            <div class="heading_container">
                <h2>
                    Meet The Team
                </h2>
                <p>
                    Great teamwork is the only way we create the breakthroughs that define our success.
                </p>
            </div>
        </div>
        <div class="team_container">
            <div class="box b-1">
                <div class="img-box">
                    <img src="{{ asset('frontendAssets') }}/images/t-1.jpeg" alt="">
                </div>
                <div class="detail-box">
                    <h5>
                        Narayan Chandra Ghosh
                    </h5>
                    <p>
                        Managing Director & CEO, TricomSMS
                    </p>
                    <div class="social_box">
                        <a href="">
                            <img src="{{ asset('frontendAssets') }}/images/fb.png" alt="">
                        </a>
                        <a href="">
                            <img src="{{ asset('frontendAssets') }}/images/twitter.png" alt="">
                        </a>
                        <a href="">
                            <img src="{{ asset('frontendAssets') }}/images/linkedin.png" alt="">
                        </a>
                        <a href="">
                            <img src="{{ asset('frontendAssets') }}/images/insta.png" alt="">
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- end team section -->

    <!-- client section -->

    <section class="client_section layout_padding-bottom">
        <div class="container">
            <div class="heading_container">
                <h2>
                    Testimonial
                </h2>
                <p>
                    Customer comments, Service bridging.
                </p>
            </div>
        </div>
        <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="container">
                        <div class="box">
                            <div class="img-box">
                                <img src="{{ asset('frontendAssets') }}/images/jp.jpg" alt="" style="width: 100px; height: 100px; border-radius: 50%">
                            </div>
                            <div class="detail-box">
                                <h6>
                                    Mohammad Jewel
                                </h6>
                                <p>
                                    I want to thank you for a terrific diving vacation last month. The entire marketing is awsome. For the company growth all the credit goes to your tremendous service.
                                </p>
                                <img src="{{ asset('frontendAssets') }}/images/quote.png" alt="">
                            </div>
                        </div>
                    </div>
                </div>
               
                <div class="carousel-item">
                    <div class="container">
                        <div class="box">
                            <div class="img-box">
                                 <img src="{{ asset('frontendAssets') }}/images/joti.jpg" alt="" style="width: 100px; height: 100px; border-radius: 50%">
                            </div>
                            <div class="detail-box">
                                <h6>
                                    Joti Kumar
                                </h6>
                                <p>
                                    “I know you have many responsibilities to take care of yourself. Thank you for guiding me on this project.”
                                </p>
                                <img src="{{ asset('frontendAssets') }}/images/quote.png" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel_btn-container">
                <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                    <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                    <span class="sr-only">Next</span>
                </a>
            </div>
        </div>

    </section>

    <!-- end client section -->

    <div class="footer_bg">

        <!-- contact section -->
        <section class="contact_section layout_padding" id="contactLink">
            <div class="container">
                <div class="heading_container">
                    <h2>
                        Get In touch
                    </h2>
                </div>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-8 mx-auto">
                        <form>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <input type="text" class="form-control" id="inputName4" placeholder="Name ">
                                </div>
                                <div class="form-group col-md-6">
                                    <input type="email" class="form-control" id="inputEmail4" placeholder="Email id">
                                </div>

                            </div>
                            <div class="form-row">
                                <div class="form-group col">
                                    <input type="text" class="form-control" id="inputSubject4" placeholder="Subject">
                                </div>
                            </div>
                            <div class="form-group">
                                <input type="text" class="form-control" id="inputMessage" placeholder="Message">
                            </div>
                            <div class="d-flex justify-content-center">
                                <button type="submit" class="">Send</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>


        <!-- end contact section -->



        <!-- info section -->
        <section class="info_section layout_padding2">
            <div class="container">
                <div class="row">
                    <div class="col-md-3">
                        <div class="info_logo">
                            <h3>
                                TricomSMS
                            </h3>
                            <h6>Head Office</h6>
                            <p>
                                2/C, Purana Paltan, Shawon Tower(14th Floor), Suit#B, Dhaka-1000.
                            </p>
                            <h6>Site Office</h6>
                            <p>House 89/A, Road 8/A(New) 15(Old), Dhanmondi, Dhaka-1205 </p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info_links">
                            <h4>
                                BASIC LINKS
                            </h4>
                            <ul class="  ">
                                <li class=" active">
                                    <a class="" href="{{ route('home') }}">Home <span class="sr-only">(current)</span></a>
                                </li>
                                <li class="">
                                    <a class="" href="#about"> About</a>
                                </li>
                                <li class="">
                                    <a class="" href="#serviceid"> Services </a>
                                </li>
                                <li class="">
                                    <a class="" href="#contactLink">Contact Us</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info_contact">
                            <h4>
                                CONTACT DETAILS
                            </h4>
                            <a href="">
                                <div class="img-box">
                                    <img src="{{ asset('frontendAssets') }}/images/telephone-white.png" width="12px" alt="">
                                </div>
                                <p>
                                    +880 1309-514133
                                </p>
                            </a>
                            <a href="">
                                <div class="img-box">
                                    <img src="{{ asset('frontendAssets') }}/images/envelope-white.png" width="18px" alt="">
                                </div>
                                <p>
                                    info@tricomsms.com
                                </p>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info_form ">
                            <h4>
                                NEWSLETTER
                            </h4>
                            <form action="">
                                <input type="email" placeholder="Enter your email">
                                <button>
                                    Subscribe
                                </button>
                            </form>
                            <div class="social_box">
                                <a href="https://www.facebook.com/tricomsms?mibextid=ZbWKwL">
                                    <img src="{{ asset('frontendAssets') }}/images/info-fb.png" alt="">
                                </a>
                                <a href="">
                                    <img src="{{ asset('frontendAssets') }}/images/info-twitter.png" alt="">
                                </a>
                                <a href="">
                                    <img src="{{ asset('frontendAssets') }}/images/info-linkedin.png" alt="">
                                </a>
                                <a href="">
                                    <img src="{{ asset('frontendAssets') }}/images/info-youtube.png" alt="">
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- end info_section -->


        <!-- footer section -->
        <section class="container-fluid footer_section">
            <div class="container">
               
                <p>
                    &copy; <span id="displayYear"></span> Designed By
                    <a href="https://digitalhubbd.com/">Digital Hub Bangladesh Limited</a>
                </p>
            </div>
        </section>
        <!-- footer section -->

    </div>

@endsection
