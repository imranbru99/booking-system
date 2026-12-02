@extends('layouts.app')

@section('title', 'Bookingslot')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Busan</p>
        <h1>Bookingslot</h1>
        <p>Bookingslot is a booking: who, when, the service, and a confirmed flag.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Bookings</a>
        </div>
        <ul><li><strong>Who</strong> — stored on each Booking System record.</li><li><strong>When</strong> — stored on each Booking System record.</li><li><strong>Service</strong> — stored on each Booking System record.</li><li><strong>Confirmed</strong> — stored on each Booking System record.</li></ul>
    </div>
</section>
@endsection
