@extends('layouts.base')

@section('nav-links')
    <a href="{{ route('teacher.dashboard') }}"
       class="px-3 py-1.5 rounded-lg text-sm font-medium {{ request()->routeIs('teacher.dashboard') ? 'bg-amber-50 text-amber-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
        Dashboard
    </a>
@endsection

@section('navbar')
    @include('layouts.partials.navbar', [
        'homeRoute' => route('teacher.dashboard'),
        'portalLabel' => 'Teacher Portal',
        'badgeClasses' => 'bg-amber-100 text-amber-800',
    ])
@endsection
