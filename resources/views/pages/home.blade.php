@extends('layouts.app')
@section('title', 'Fieldtable')
@section('meta_description', 'For real estate in Penang, Fieldtable uses Viewing Scheduler instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Penang · Real estate</p>
<h1>Viewing Scheduler</h1>
<p>For real estate in Penang, Fieldtable uses Viewing Scheduler instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Fieldtable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Fieldtable keeps</h2>
<p class="lede">These six books are the operating record for Viewing Scheduler. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Viewing Scheduler</h3><p>Property, Address, Agent, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Viewing Scheduler</h3><p>Account, Contact, Customer since, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fieldtable</h3><p>Reference, Receipt sent, Late fee, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Penang</h3><p>Phone, Hours this week, Active, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Viewing Scheduler</h3><p>Supplier contact, Contract until, Supply note, Currency</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fieldtable</h3><p>Witness, Minutes, Next step, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Fieldtable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@viewing-scheduler.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@viewing-scheduler.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
