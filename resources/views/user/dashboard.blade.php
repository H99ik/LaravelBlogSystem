{{-- resources/views/user/dashboard.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="container">
    <h1>User Dashboard</h1>
    <p>Welcome, {{ Auth::user()->name }} ({{ Auth::user()->role }})</p>
    <p>You can view your profile and interact with blog posts.</p>
</div>
@endsection