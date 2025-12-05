@extends('layouts.home')
@section('content') 
<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
	<div class="col-11 col-sm-8 col-md-5 col-lg-4">

		<div class="card shadow"
		style="
		background: rgba(255, 255, 255, 0.5);
		backdrop-filter: blur(10px);
		-webkit-backdrop-filter: blur(10px);
		border-radius: 12px;
		border: 1px solid rgba(255,255,255,0.3);
		">

		<h4 class="text-center mt-4">
			<img src="{{ asset('template/img/logo_default.png') }}" style="max-width: 40px;">
			{{ config('app.name') }}
		</h4>

		<div class="card-body">

			@if($errors->has('errorlogin'))
			<div class="alert alert-danger text-center">
				{{ $errors->first('errorlogin') }}
			</div>
			@endif

			<form action="{{ route('authenticate') }}" method="post">
				@csrf

				{{-- Username --}}
				<div class="form-group row mb-3">
					<label class="col-12 col-sm-4 col-form-label fw-bold">Username</label>
					<div class="col-12 col-sm-8">
						<input type="text" name="username"
						value="{{ old('username') }}"
						class="form-control @error('username') is-invalid @enderror"
						placeholder="Username">
					</div>
				</div>

				{{-- Password --}}
				<div class="form-group row mb-3">
					<label class="col-12 col-sm-4 col-form-label fw-bold">Password</label>
					<div class="col-12 col-sm-8">
						<input type="password" name="password"
						class="form-control @error('password') is-invalid @enderror"
						placeholder="Password">
					</div>
				</div>

				{{-- Button --}}
				<div class="form-group row">
					<div class="col-12 col-sm-4"></div>
					<div class="col-12 col-sm-8">
						<button type="submit" class="btn btn-primary btn-sm w-100">
							Sign-in <i class="fas fa-key"></i>
						</button>
					</div>
				</div>

			</form>

		</div>
	</div>

</div>
</div>
@endsection
