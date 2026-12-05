@extends('layouts.admin')

@section('title', 'Admin Dashboard - Project Management')

@section('content')
<div class="space-y-6">

    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-rose-600 to-rose-700 rounded-2xl p-6 text-white shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-800 text-rose-100 mb-2">
                Administrator Portal
            </div>
            <h2 class="text-2xl font-bold">Welcome, {{ $user->name }}</h2>
            <p class="text-rose-100 text-sm mt-1">Full system administration and student monitoring control.</p>
        </div>
        <div class="text-sm bg-white/10 backdrop-blur-sm px-4 py-2 rounded-xl border border-white/20">
            Role: <span class="font-bold uppercase tracking-wider">{{ $user->role }}</span>
        </div>
    </div>

    <!-- Stats Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Teachers</p>
            <p class="text-2xl font-bold text-slate-900 mt-1">12</p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Students</p>
            <p class="text-2xl font-bold text-slate-900 mt-1">148</p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Active Projects</p>
            <p class="text-2xl font-bold text-indigo-600 mt-1">36</p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">System Status</p>
            <p class="text-sm font-bold text-emerald-600 mt-2 flex items-center">
                <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2"></span> Operational
            </p>
        </div>
    </div>

    <!-- Admin Actions Section -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h3 class="text-lg font-bold text-slate-900 mb-4">Admin Capabilities</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="p-4 rounded-xl border border-slate-200 hover:border-rose-300 hover:bg-rose-50/50 transition cursor-pointer">
                <h4 class="font-semibold text-slate-900 text-sm">User Management</h4>
                <p class="text-xs text-slate-500 mt-1">Create, update, and manage student and teacher accounts.</p>
            </div>
            <div class="p-4 rounded-xl border border-slate-200 hover:border-rose-300 hover:bg-rose-50/50 transition cursor-pointer">
                <h4 class="font-semibold text-slate-900 text-sm">All Projects</h4>
                <p class="text-xs text-slate-500 mt-1">Monitor project lifecycle, submissions, and milestones.</p>
            </div>
            <div class="p-4 rounded-xl border border-slate-200 hover:border-rose-300 hover:bg-rose-50/50 transition cursor-pointer">
                <h4 class="font-semibold text-slate-900 text-sm">System Logs & Audits</h4>
                <p class="text-xs text-slate-500 mt-1">Review authentication and monitoring activity logs.</p>
            </div>
        </div>
    </div>

</div>
@endsection
