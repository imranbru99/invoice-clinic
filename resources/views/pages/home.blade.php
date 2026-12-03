@extends('layouts.app')
@section('title', 'Silverandco')
@section('meta_description', 'In Auckland, Silverandco runs Invoice Clinic as the daily book of the clinic, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Auckland · Healthcare</p>
<h1>Invoice Clinic</h1>
<p>In Auckland, Silverandco runs Invoice Clinic as the daily book of the clinic, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Silverandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Silverandco keeps</h2>
<p class="lede">These six books are the operating record for Invoice Clinic. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Invoice Clinic</h3><p>Invoice number, Bill to, Due, Paid</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Invoice Clinic</h3><p>Patient, Chart, Visits, Next visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Silverandco</h3><p>Currency, Late fee, Issued, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Auckland</h3><p>Emergency contact, Shift, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Invoice Clinic</h3><p>Supplier SKU, Lead days, Supplier contact, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Silverandco</h3><p>File reference, Minutes, Visible to the team, Time</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Silverandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@invoice-clinic.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@invoice-clinic.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
