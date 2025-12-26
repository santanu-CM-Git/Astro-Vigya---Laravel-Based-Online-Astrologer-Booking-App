@extends('loginLayout.loginHeader')
@section('content')


<div class="sufee-login d-flex align-content-center flex-wrap" style="background-color: wheat;">
    <div class="container">
        
        <div class="login-content">
            <div class="login-logo">
                <a href="index.html">
                    <img class="align-content" src="images/logo.png" alt="">
                </a>
            </div>
            
            <div class="login-form">
                <form method="post" action="{{route('login.submit')}}">
                    @csrf
                    <div class="form-group">
                        <label>Email address</label>
                        <input type="email" class="form-control" name="email" value="" placeholder="Email">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" class="form-control" name="password" value="" placeholder="Password">
                    </div>


                    <input type="submit" name="admin_login" value="Sign in" class="btn btn-success btn-flat m-b-30 m-t-30">
                </form>
            </div>
        </div>
    </div>
</div>

@endsection