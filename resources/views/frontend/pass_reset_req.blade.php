@extends('frontend.formMaster')
@section('title')
    Password Reset
@endsection
@section('content')
    <div class="contact1">
        <div class="container-contact1">
            <div class="contact1-pic js-tilt" data-tilt>
                <img src="{{ asset('form') }}/images/img-01.png" alt="IMG">
            </div>

            <form action="{{ route('guest.pass.reset.req.send')}}" method="POST" class="contact1-form validate-form">
                @csrf
                <span class="contact1-form-title">
					Password Reset Request Form
				</span>
                @if (session('reqsend'))
                    <div class="alert alert-success">
                        {{ session('reqsend') }}
                    </div>
                @endif

                <div class="wrap-input1 validate-input" data-validate = "Name is required">
                    <input class="input1" type="email" name="email" placeholder="Email">
                    <span class="shadow-input1"></span>
                </div>

                <div class="container-contact1-form-btn">
                    <button class="contact1-form-btn">
						<span>
							Send Request
							<i class="fa fa-long-arrow-right" aria-hidden="true"></i>
						</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
