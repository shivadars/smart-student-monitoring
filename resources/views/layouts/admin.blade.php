@extends('layouts.base')

@section('nav-links')
    <a href="{{ route('admin.dashboard') }}"
       class="px-3 py-1.5 rounded-lg text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-rose-50 text-rose-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
        Dashboard
    </a>
@endsection

@section('navbar')
    @include('layouts.partials.navbar', [
        'homeRoute' => route('admin.dashboard'),
        'portalLabel' => 'Administrator Portal',
        'badgeClasses' => 'bg-rose-100 text-rose-800',
    ])
@endsection
