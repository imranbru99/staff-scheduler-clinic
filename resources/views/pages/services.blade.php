@extends('layouts.app')
@section('title', 'Staff Scheduler Clinic')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Staff Scheduler Clinic at Pebbleyard is how a Paris clinic opens the day: who is booked, what is owed, and what is running low.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Staff Scheduler Clinic</h3><p>Chart, Clinician, Fee, Note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Staff Scheduler Clinic</h3><p>Patient, Chart, Visits, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Pebbleyard</h3><p>Currency, Issued, Due, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Paris</h3><p>Skill, Review, Badge, Shift</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Staff Scheduler Clinic</h3><p>Supplier SKU, Pack quantity, Minimum order, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Pebbleyard</h3><p>Location, Follow up, File reference, Minutes</p></div></a></div>
</div></section>
@endsection
