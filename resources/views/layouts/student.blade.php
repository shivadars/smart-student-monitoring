@extends('layouts.base')

@section('nav-links')
    <a href="{{ route('student.dashboard') }}"
       class="px-3 py-1.5 rounded-lg text-sm font-medium {{ request()->routeIs('student.dashboard') ? 'bg-emerald-50 text-emerald-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
        Dashboard
    </a>
@endsection

@section('navbar')
    @include('layouts.partials.navbar', [
        'homeRoute' => route('student.dashboard'),
        'portalLabel' => 'Student Workspace',
        'badgeClasses' => 'bg-emerald-100 text-emerald-800',
    ])
@endsection
