@extends('layouts.app')
@section('title', 'Purchase Order Clinic')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>In Nairobi, Brightandco runs Purchase Order Clinic as the daily book of the clinic, from the first quote to the paid invoice.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Purchase Order Clinic</h3><p>Purchase order number, Vendor, Needed by, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Purchase Order Clinic</h3><p>Patient, Chart, Visits, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Brightandco</h3><p>Currency, Late fee, Approved, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Nairobi</h3><p>Phone, Hired, Station, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Purchase Order Clinic</h3><p>Supplier SKU, Last cost, Preferred, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Brightandco</h3><p>Witness, Visible to the team, Time, Follow up</p></div></a></div>
</div></section>
@endsection
