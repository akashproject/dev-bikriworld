<x-admin-layout>
    <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
            <!-- Register -->
            <div class="card">
                @if ($errors->any())
					<div class="alert alert-danger">
						<ul>
							@foreach ($errors->all() as $error)
								<li>{{ $error }}</li>
							@endforeach
						</ul>
					</div>
				@endif
                <div class="card-body">
                    <!-- Logo -->
                    <div class="app-brand justify-content-center">
                        <x-authentication-card-logo />
                    </div>
                    <!-- /Logo -->
                    <h4 class="mb-2">Welcome to {{ config('app.name', 'Admin Panel') }}!</h4>
                    <p class="mb-4">Please sign-in to your account and start the adventure</p>
                    @if(session()->has('message'))
					<div class="alert alert-danger">
						{{ session()->get('message') }}
					</div>
				    @endif
                    <form id="formAuthentication" class="mb-3" action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <x-label for="email" value="{{ __('Email') }}" />
                            <x-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                        </div>
                        <div class="mb-3 form-password-toggle">
                            <div class="d-flex justify-content-between">
                                <x-label class="form-label" for="password" value="{{ __('Password') }}" />
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}">
                                        <small> {{ __('Forgot Password?') }}</small>
                                    </a>
                                @endif
                            </div>
                            <div class="input-group input-group-merge">
                                <x-input id="password" type="password" name="password" required autocomplete="current-password" />
                                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} />
                                <label class="form-check-label" for="remember">
                                    {{ __('Remember Me') }}
                                </label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary d-grid w-100">
                                {{ __('Sign in') }}
                            </button>
                        </div>
                    </form>
                    
                    <!-- <p class="text-center">
                        <span>New on our platform?</span>
                        <a href="{{ route('register') }}">
                            <span>Create an account</span>
                        </a>
                    </p> -->
                </div>
            </div>
            <!-- /Register -->
        </div>
    </div>
</x-admin-layout>
