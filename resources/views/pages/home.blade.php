@extends('layouts.app')
@section('title', 'Pebbleyard')
@section('meta_description', 'Staff Scheduler Clinic at Pebbleyard is how a Paris clinic opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Paris · Healthcare</p>
<h1>Staff Scheduler Clinic</h1>
<p>Staff Scheduler Clinic at Pebbleyard is how a Paris clinic opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Pebbleyard</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Pebbleyard keeps</h2>
<p class="lede">These six books are the operating record for Staff Scheduler Clinic. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Staff Scheduler Clinic</h3><p>Chart, Clinician, Fee, Note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Staff Scheduler Clinic</h3><p>Patient, Chart, Visits, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Pebbleyard</h3><p>Currency, Issued, Due, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Paris</h3><p>Skill, Review, Badge, Shift</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Staff Scheduler Clinic</h3><p>Supplier SKU, Pack quantity, Minimum order, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Pebbleyard</h3><p>Location, Follow up, File reference, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Pebbleyard Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@staff-scheduler-clinic.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@staff-scheduler-clinic.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
