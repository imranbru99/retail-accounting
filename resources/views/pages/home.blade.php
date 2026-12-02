@extends('layouts.app')
@section('title', 'Orchardlane')
@section('meta_description', 'Retail Accounting is the operating desk Orchardlane uses in Jakarta for retail work: customers, stock, money, and the people on the shop.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Jakarta · Retail</p>
<h1>Retail Accounting</h1>
<p>Retail Accounting is the operating desk Orchardlane uses in Jakarta for retail work: customers, stock, money, and the people on the shop.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Orchardlane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Orchardlane keeps</h2>
<p class="lede">These six books are the operating record for Retail Accounting. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Retail Accounting</h3><p>Counter, SKU, Aisle, Sold on</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Retail Accounting</h3><p>Shopper, Loyalty code, Visits, Preferred aisle</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Orchardlane</h3><p>Money record, Payer, Money state, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Jakarta</h3><p>Person, Shift, Hourly rate, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Retail Accounting</h3><p>Supplier, Supplier SKU, Pack quantity, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Orchardlane</h3><p>Entry, Time, Location, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Orchardlane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@retail-accounting.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@retail-accounting.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
