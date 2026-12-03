@extends('layouts.app')
@section('title', 'Juniperandco')
@section('meta_description', 'Juniperandco in Dublin: For healthcare in Dublin, Juniperandco uses Multi Currency Clinic instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dublin · Healthcare</p>
<h1>Multi Currency Clinic</h1>
<p>Juniperandco in Dublin: For healthcare in Dublin, Juniperandco uses Multi Currency Clinic instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Juniperandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Juniperandco keeps</h2>
<p class="lede">These six books are the operating record for Multi Currency Clinic. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Multi Currency Clinic</h3><p>Chart, Clinician, Fee, Channel</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Multi Currency Clinic</h3><p>Patient, Chart, Visits, Consent</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Juniperandco</h3><p>Reference, Chase on, Currency, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dublin</h3><p>Badge, Language, Shift, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Multi Currency Clinic</h3><p>Supplier SKU, Preferred, Minimum order, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Juniperandco</h3><p>Owner, Location, Follow up, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Juniperandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@multi-currency-clinic.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@multi-currency-clinic.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
