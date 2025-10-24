{{-- resources/views/editor/dashboard.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editor Dashboard</h1>
    <p>Welcome, {{ Auth::user()->name }} ({{ Auth::user()->role }})</p>
    <p>You can manage and edit blog posts from here.</p>
</div>
@endsection