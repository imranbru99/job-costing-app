@extends('layouts.app')
@section('title', 'Silverforge')
@section('meta_description', 'Taipei is where Silverforge put Job Costing App. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Taipei · Construction</p>
<h1>Job Costing App</h1>
<p>Taipei is where Silverforge put Job Costing App. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Silverforge</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Silverforge keeps</h2>
<p class="lede">These six books are the operating record for Job Costing App. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Job Costing App</h3><p>Job code, Site, Percent done, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Job Costing App</h3><p>Account, Contact, City, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Silverforge</h3><p>Payer, Due, Paid, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Taipei</h3><p>Role title, Hourly rate, Station, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Job Costing App</h3><p>Item, Last cost, Lead days, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Silverforge</h3><p>Location, Closed, Minutes, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Silverforge Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@job-costing-app.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@job-costing-app.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
