@extends('layouts.app')
@section('title', 'Beaconpost')
@section('meta_description', 'For agriculture in Oslo, Beaconpost uses Farm Form Builder instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Oslo · Agriculture</p>
<h1>Farm Form Builder</h1>
<p>For agriculture in Oslo, Beaconpost uses Farm Form Builder instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Beaconpost</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Beaconpost keeps</h2>
<p class="lede">These six books are the operating record for Farm Form Builder. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Farm Form Builder</h3><p>Field, Crop or herd, Irrigated, External reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Farm Form Builder</h3><p>Account, Contact, Account note, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Beaconpost</h3><p>Money record, Issued, Due, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Oslo</h3><p>Person, Shift, Phone, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Farm Form Builder</h3><p>Supplier, Supplier SKU, Lead days, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Beaconpost</h3><p>Entry, Time, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Beaconpost Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@farm-form-builder.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@farm-form-builder.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
