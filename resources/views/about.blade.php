@extends('layouts.app')

@section('title', 'About Coconut Bus')

@section('content')

<!-- Hero Section -->
<div class="bg-light text-center py-5 mb-4">
    <h1 class="fw-bold">About Us 🥥</h1>
    <p class="lead text-muted">Where every journey begins with a coconut… and a monkey 🐒</p>
</div>

<!-- Content -->
<div class="container">

    <!-- Story -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h3 class="mb-3">🌴 Our Story</h3>
            <p>
                Welcome to Coconut Bus, where every journey begins with a coconut… and a monkey.
            </p>
            <p>
                Our story didn’t start in a boardroom. It started on a tropical island, under a coconut tree,
                where our founder had a life-changing encounter with a highly intelligent monkey.
            </p>
        </div>
    </div>

    <!-- Why Coconut -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h3 class="mb-3">🥥 Why Coconut?</h3>
            <p>Coconuts represent simplicity, sustainability, and survival.</p>

            <ul class="list-group list-group-flush mt-3">
                <li class="list-group-item">Reliable</li>
                <li class="list-group-item">Efficient</li>
                <li class="list-group-item">Naturally stress-free</li>
            </ul>
        </div>
    </div>

    <!-- What We Do -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h3 class="mb-3">🚌 What We Do</h3>
            <p>We transform everyday travel into something smoother and more enjoyable.</p>

            <div class="alert alert-secondary mt-3">
                <strong>“If a monkey can plan better routes, so can we.”</strong>
            </div>
        </div>
    </div>

    <!-- Monkey Section -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h3 class="mb-3">🐵 The Monkey Behind It All</h3>
            <p>Our monkey is not just a mascot.</p>

            <ul class="list-group list-group-flush mt-3">
                <li class="list-group-item">Our inspiration</li>
                <li class="list-group-item">Our quality controller</li>
                <li class="list-group-item">Occasionally our biggest critic</li>
            </ul>
        </div>
    </div>

    <!-- Mission -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h3 class="mb-3">🌴 Our Mission</h3>
            <p>
                To create a smarter, simpler, and slightly more fun transportation experience—one coconut at a time.
            </p>
        </div>
    </div>

</div>

@endsection