@extends('layouts.app')

@section('content')
<section class="py-5 my-5">
    <div class="containter text-center mt-3 pt-5">
        <h2 class="font-weight-bold mb-3">Register</h2>
        
    </div>

   <div class="container mx-auto">
    <form action="{{ route('UserRegisterSubmit') }}" id="register-form" method="POST">
        @csrf

        {{-- Error Message --}}
        @if(isset($_GET['error']))
            <p style="color:red;">{{ $_GET['error'] }}</p>
        @endif

        <div class="form-group">
            <label>Name</label>
            <input type="text" class="form-control" id="register-name" name="name" placeholder="Name" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="text" class="form-control" id="register-email" name="email" placeholder="Email" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" class="form-control" id="register-password" name="password" placeholder="Password" required>
        </div>

        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" class="form-control" id="register-confirm-password" name="password_confirmation" placeholder="Confirm Password" required>
        </div>

        {{-- ✅ NEW: Role Selection --}}
        <div class="form-group mt-3">
            <label for="role">Register As</label>
            <select name="role" class="form-control mt-1" required>
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
        </div>

        <div class="form-group mt-3">
            <input type="submit" class="btn btn-primary" id="register-btn" name="register" value="Register">
        </div>

        <div class="form-group mt-3">
            <a href="{{ route('login') }}" id="login-url" class="btn btn-link">
                Do you have an account? Login
            </a>
        </div>
    </form>
</div>
</section>
@endsection