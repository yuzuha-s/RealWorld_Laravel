@extends('layouts.default')
@section('title', 'Sign up — Conduit')

@section('content')

    <div class="auth-page">
        <div class="container page">
            <div class="row">
                <div class="col-md-6 offset-md-3 col-xs-12">
                    <h1 class="text-xs-center">Sign up</h1>
                    <p class="text-xs-center">
                        <a href="/register">Need an account?</a>
                    </p>

                    <ul class="error-messages">
                        <li>That email is already taken</li>
                    </ul>

                    @if ($errors->any())
                        <div>
                            <ul class="error-messages">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login.signup.store') }}" method="POST">
                        @csrf
                        <fieldset class="form-group">
                            <input class="form-control form-control-lg" type="text" placeholder="Username" name="name"
                                value="{{ old('name') }}" />
                        </fieldset>

                        <fieldset class="form-group">
                            <input class="form-control form-control-lg" type="email" placeholder="Email" name="email"
                                value="{{ old('email') }}" />
                        </fieldset>

                        <fieldset class="form-group">
                            <input class="form-control form-control-lg" type="password" placeholder="Password"
                                name="password" value="{{ old('password') }}" />
                        </fieldset>

                        <button class="btn btn-lg btn-primary pull-xs-right">Sign in</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
