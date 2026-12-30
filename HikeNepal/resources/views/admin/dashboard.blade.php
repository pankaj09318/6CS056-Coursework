
@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')

<div class="dashboard">

    <h1>Admin Dashboard</h1>

    <p>Welcome, {{ Auth::user()->name }}.</p>

    <p>You are logged in as an administrator.</p>

    <h3>Administration</h3>

    <ul>
        <li>Manage hiking trails</li>
        <li>Manage trail categories</li>
        <li>Manage registered users</li>
        <li>Review submitted trail reports</li>
    </ul>

</div>

@endsection
