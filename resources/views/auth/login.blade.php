@extends('layouts.main_layout')

@section('content')
<div class="d-flex justify-content-center gap-3 mt-5">
    <a href="{{ route('login_user', ['id' => 1]) }}" class="btn btn-lg btn-outline-danger">
        Login Admin
    </a>

    <a href="{{ route('login_user', ['id' => 2]) }}" class="btn btn-lg btn-outline-primary">
        Login User
    </a>

    <a href="{{ route('login_user', ['id' => 3]) }}" class="btn btn-lg btn-outline-secondary">
        Login Visitor
    </a>
</div>
@endsection
