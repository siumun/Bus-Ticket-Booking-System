@extends('layouts.home')

@section('content')


<div style="height:300px; overflow:hidden;">
    <img src="{{ asset('images/homepage2.jpeg') }}"
         style="width:100%; height:300px; object-fit:cover;">
</div>

<div class="w-100 bg-warning-subtle py-5 text-center">

    <div class="container">

        <h2 class="fw-bold mb-3">
            Your Journey Starts Here
        </h2>

        <p class="text-muted mb-4 fs-5">
            Book your bus tickets easily, safely, and instantly
        </p>

        <a href="/search" class="btn btn-warning btn-lg px-5 py-2 shadow-sm rounded-pill">
            Book Now
        </a>

    </div>

</div>

<!-- FAQ SECTION -->
<div class="container py-4">

    <div class="card">

        <div class="card-header">
            Frequently Asked Questions
        </div>

        <div class="card-body">

            @php
                $faqs = [
                    ['q' => 'How do I book a bus ticket?', 'a' => 'You can book your ticket through our booking page by selecting a trip and confirming your seat.'],
                    ['q' => 'Can I change my seat?', 'a' => 'Seat changes are not allowed. But you can cancel your current booking and rebook'],
                    ['q' => 'What payment methods?', 'a' => 'We accept credit card and e-wallet payments..'],
                    ['q' => 'Can I cancel booking?', 'a' => 'Yes, cancellation is allowed before the departure time, subject to the refund policy.'],
                    ['q' => 'Do I need an account?', 'a' => 'Yes, you must log in or register an account to make a booking.'],
                    ['q' => 'How do I choose seat?', 'a' => 'You can select an available seat during the booking process before confirming payment.'],
                    ['q' => 'Is payment secure?', 'a' => 'Yes, all transactions are fully secured and encrypted.'],
                    ['q' => 'What if I miss bus?', 'a' => 'Missed buses are non-refundable and cannot be rescheduled.'],
                    ['q' => 'Can I book multiple tickets?', 'a' => 'No, each booking allows only one ticket per transaction. You must make separate bookings for additional tickets.'],
                ];
            @endphp

            @foreach($faqs as $i => $faq)
                <div class="mb-2">
                    <button class="btn btn-light w-100 text-start"
                            data-bs-toggle="collapse"
                            data-bs-target="#faq{{ $i }}">
                        {{ $faq['q'] }}
                    </button>

                    <div id="faq{{ $i }}" class="collapse">
                        <div class="card card-body">
                            {{ $faq['a'] }}
                        </div>
                    </div>
                </div>
            @endforeach

        </div>

    </div>

</div>

@endsection