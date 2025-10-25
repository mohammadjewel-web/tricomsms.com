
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

