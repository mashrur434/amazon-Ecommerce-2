@extends('layouts.app')

@section('content')
<section class="py-5 my-5">
    <div class="containter text-center mt-3 pt-5">
        <h2 class="font-weight-bold mb-3">Log In</h2>
    </div>

    <div class="container mx-auto">
        @if(session('error'))
<p style="color:red; text-align:center;">
    {{ session('error') }}
</p>
@endif
        <form action="{{ route('UserLoginSubmit') }}" method="POST" id="login-form">
            @csrf
          <p class="text-center" style="color:red"><?php if(isset($_GET['error'])){echo $_GET['error'];}?></p>
            <div class="form-group">
                <label for="login-email">Email</label>
                <input type="text" class="form-control" id="login-email" name="email" placeholder="Email" required>
            </div>
            <div class="form-group">
                <label for="login-password">Password</label>
                <input type="password" class="form-control" id="login-password" name="password" placeholder="Password" required>
            </div>
            <div class="form-group">
                <input type="submit" class="btn btn-primary" id="register-btn" name="register" value="Login">
            </div>
            <div class="form-group">
                <a href="{{ route('Register') }}" id="register-url" class="btn">Don't have account? Register</a>
            </div>
        </form>
    </div>
</section>
@endsection