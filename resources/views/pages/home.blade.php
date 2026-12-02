@extends('layouts.app')
@section('title', 'Pebbledesk')
@section('meta_description', 'Kathmandu is where Pebbledesk put Restaurant KPI. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Kathmandu · Restaurant</p>
<h1>Restaurant KPI</h1>
<p>Kathmandu is where Pebbledesk put Restaurant KPI. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Pebbledesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Pebbledesk keeps</h2>
<p class="lede">These six books are the operating record for Restaurant KPI. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Restaurant KPI</h3><p>Ticket, Table, Course, Bill</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Restaurant KPI</h3><p>Guest, Favourite dish, Usual covers, Account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Pebbledesk</h3><p>Money record, Tax, Method, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Kathmandu</h3><p>Person, Hours this week, Active, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Restaurant KPI</h3><p>Supplier, Preferred, Minimum order, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Pebbledesk</h3><p>Owner, Location, Cost impact, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Pebbledesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@restaurant-kpi.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@restaurant-kpi.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
