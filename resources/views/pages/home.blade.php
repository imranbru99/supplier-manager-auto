@extends('layouts.app')
@section('title', 'Timberloft')
@section('meta_description', 'In Medellin, Timberloft runs Supplier Manager Auto as the daily book of the garage, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Medellin · Automotive</p>
<h1>Supplier Manager Auto</h1>
<p>In Medellin, Timberloft runs Supplier Manager Auto as the daily book of the garage, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Timberloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Timberloft keeps</h2>
<p class="lede">These six books are the operating record for Supplier Manager Auto. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Supplier Manager Auto</h3><p>Job card, Plate, Due, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Supplier Manager Auto</h3><p>Account, Contact, Due, Location</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Timberloft</h3><p>Payer, Method, Reference, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Medellin</h3><p>Phone, Hours this week, Active, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Supplier Manager Auto</h3><p>Supplier SKU, Pack quantity, Lead days, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Timberloft</h3><p>Owner, Closed, What happened, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Timberloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@supplier-manager-auto.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@supplier-manager-auto.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
