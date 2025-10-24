{{-- resources/views/admin/dashboard.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Admin Dashboard</h1>
    <p>Welcome, {{ Auth::user()->name }} ({{ Auth::user()->role }})</p>
    <p>You have full access to manage posts, users, categories, and more.</p>
</div>
@endsection