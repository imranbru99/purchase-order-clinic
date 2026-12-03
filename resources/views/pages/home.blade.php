@extends('layouts.app')
@section('title', 'Brightandco')
@section('meta_description', 'In Nairobi, Brightandco runs Purchase Order Clinic as the daily book of the clinic, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Nairobi · Healthcare</p>
<h1>Purchase Order Clinic</h1>
<p>In Nairobi, Brightandco runs Purchase Order Clinic as the daily book of the clinic, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Brightandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Brightandco keeps</h2>
<p class="lede">These six books are the operating record for Purchase Order Clinic. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Purchase Order Clinic</h3><p>Purchase order number, Vendor, Needed by, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Purchase Order Clinic</h3><p>Patient, Chart, Visits, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Brightandco</h3><p>Currency, Late fee, Approved, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Nairobi</h3><p>Phone, Hired, Station, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Purchase Order Clinic</h3><p>Supplier SKU, Last cost, Preferred, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Brightandco</h3><p>Witness, Visible to the team, Time, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Brightandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@purchase-order-clinic.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@purchase-order-clinic.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
