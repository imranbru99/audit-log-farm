@extends('layouts.app')
@section('title', 'Hearthpost')
@section('meta_description', 'Cairo is where Hearthpost put Audit Log Farm. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Cairo · Agriculture</p>
<h1>Audit Log Farm</h1>
<p>Cairo is where Hearthpost put Audit Log Farm. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Hearthpost</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Hearthpost keeps</h2>
<p class="lede">These six books are the operating record for Audit Log Farm. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Audit Log Farm</h3><p>Field, Crop or herd, Field note, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Audit Log Farm</h3><p>Account, Contact, Account note, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Hearthpost</h3><p>Money record, Issued, Net, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Cairo</h3><p>Person, Shift, Hired, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Audit Log Farm</h3><p>Supplier, Supplier SKU, Next delivery, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Hearthpost</h3><p>Entry, Time, File reference, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Hearthpost Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@audit-log-farm.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@audit-log-farm.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
