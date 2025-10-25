
@extends('frontend.formMaster')
@section('title')
    Login
@endsection
@section('content')
    <div class="contact1">
        <div class="container-contact1">
            <div class="contact1-pic js-tilt" data-tilt>
                <img src="{{ asset('form') }}/images/img-01.png" alt="IMG">
            </div>

            <form action="{{ route('guest.login.req')}}" method="POST" class="contact1-form validate-form">
                @csrf
                <span class="contact1-form-title">
					Login
				</span>
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success')}}
                    </div>
                @endif
                @if (session('verified'))
                    <div class="alert alert-success">
                        {{ session('verified')}}
                    </div>
                @endif

                <div class="wrap-input1 validate-input" data-validate = "Name is required">
                    <input class="input1" type="email" placeholder="Email*" name="email" value="{{ session('mail') }}">
                    <span class="shadow-input1"></span>
                </div>
                <div class="wrap-input1 validate-input" data-validate = "Password is required">
                    <input class="input1" type="password" placeholder="Password*" name="password" value="{{ session('mail') }}">
                    <span class="shadow-input1"></span>
                </div>

                <div class="container-contact1-form-btn">
                    <button class="contact1-form-btn">
						<span>
							Enter
							<i class="fa fa-long-arrow-right" aria-hidden="true"></i>
						</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if (session('login_success'))
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })

            Toast.fire({
                icon: 'success',
                title: '{{ session('login_success') }}'
            })
        </script>
    @endif
@endsection
