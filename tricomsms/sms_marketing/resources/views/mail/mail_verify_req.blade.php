{{--@extends('frontEnd.master')--}}
{{--@section('title')--}}
{{--    Mail Verify--}}
{{--@endsection--}}
{{--@section('content')--}}
{{--<section class="login">--}}
{{--    <div class="container-fluid">--}}
{{--        <div class="row">--}}
{{--            <div class="col-lg-6 col-md-8 m-auto">--}}
{{--                <div class="login-content">--}}
{{--                    <h4>Email Verify Request Form</h4>--}}
{{--                    @if (session('verify_req'))--}}
{{--                         <div class="alert alert-warning">--}}
{{--                            {{ session('verify_req') }}--}}
{{--                        </div>--}}
{{--                    @endif--}}
{{--                    @if (session('reqsend'))--}}
{{--                        <div class="alert alert-success">--}}
{{--                            {{ session('reqsend') }}--}}
{{--                        </div>--}}
{{--                    @endif--}}
{{--                    <form  action="{{ route('mail.verify.again') }}" class="sign-form widget-form " method="post">--}}
{{--                        @csrf--}}
{{--                        <div class="form-group">--}}
{{--                            <input type="email" class="form-control" placeholder="Email*" name="email" value="{{ session('mail') }}">--}}
{{--                        </div>--}}

{{--                        <div class="form-group">--}}
{{--                            <button type="submit" class="btn-custom">Send Request Again</button>--}}
{{--                        </div>--}}
{{--                        <div class="">--}}
{{--                    </form>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</section>--}}
{{--@endsection--}}

@extends('frontend.formMaster')
@section('title')
    Mail Verify
@endsection
@section('content')
    <div class="contact1">
        <div class="container-contact1">
            <div class="contact1-pic js-tilt" data-tilt>
                <img src="{{ asset('form') }}/images/img-01.png" alt="IMG">
            </div>

            <form action="{{ route('mail.verify.again')}}" method="POST" class="contact1-form validate-form">
                @csrf
                <span class="contact1-form-title">
					Email Verify Request Form
				</span>
                @if (session('verify_req'))
                    <div class="alert alert-warning">
                        {{ session('verify_req') }}
                    </div>
                @endif
                @if (session('reqsend'))
                    <div class="alert alert-success">
                        {{ session('reqsend') }}
                    </div>
                @endif

                <div class="wrap-input1 validate-input" data-validate = "Name is required">
                    <input class="input1" type="email" placeholder="Email*" name="email" value="{{ session('mail') }}">
                    <span class="shadow-input1"></span>
                </div>

                <div class="container-contact1-form-btn">
                    <button class="contact1-form-btn">
						<span>
							Send Request Again
							<i class="fa fa-long-arrow-right" aria-hidden="true"></i>
						</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

