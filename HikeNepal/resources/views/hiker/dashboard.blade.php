
@extends('layouts.app')

@section('title', 'Hiker Dashboard')

@section('content')

<div class="dashboard">

    <h1>Hiker Dashboard</h1>

    <p>Welcome, {{ Auth::user()->name }}.</p>

    <p>Explore Nepal's hiking trails with HikeNepal.</p>

    <h3>Your Activities</h3>

    <ul>
        <li>Explore hiking trails</li>
        <li>Save favourite trails</li>
        <li>Submit trail condition reports</li>
        <li>Write reviews and ratings</li>
    </ul>

</div>

@endsection
