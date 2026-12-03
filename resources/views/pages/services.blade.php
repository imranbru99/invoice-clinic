@extends('layouts.app')
@section('title', 'Invoice Clinic')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>In Auckland, Silverandco runs Invoice Clinic as the daily book of the clinic, from the first quote to the paid invoice.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Invoice Clinic</h3><p>Invoice number, Bill to, Due, Paid</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Invoice Clinic</h3><p>Patient, Chart, Visits, Next visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Silverandco</h3><p>Currency, Late fee, Issued, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Auckland</h3><p>Emergency contact, Shift, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Invoice Clinic</h3><p>Supplier SKU, Lead days, Supplier contact, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Silverandco</h3><p>File reference, Minutes, Visible to the team, Time</p></div></a></div>
</div></section>
@endsection
