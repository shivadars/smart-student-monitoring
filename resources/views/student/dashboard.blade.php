@extends('layouts.student')

@section('title', 'Student Dashboard - Project Management')

@section('content')
<div class="space-y-6">

    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 rounded-2xl p-6 text-white shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-800 text-emerald-100 mb-2">
                Student Workspace
            </div>
            <h2 class="text-2xl font-bold">Welcome, {{ $user->name }}</h2>
            <p class="text-emerald-100 text-sm mt-1">View your project assignments, tasks, and submission status.</p>
        </div>
        <div class="text-sm bg-white/10 backdrop-blur-sm px-4 py-2 rounded-xl border border-white/20">
            Role: <span class="font-bold uppercase tracking-wider">{{ $user->role }}</span>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">My Active Projects</p>
            <p class="text-2xl font-bold text-slate-900 mt-1">2</p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Pending Tasks</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">4</p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Completed Milestones</p>
            <p class="text-2xl font-bold text-slate-900 mt-1">7</p>
        </div>
    </div>

    <!-- Student Tasks Section -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h3 class="text-lg font-bold text-slate-900 mb-4">My Assigned Projects</h3>
        <div class="space-y-3">
            <div class="p-4 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/30 transition flex items-center justify-between">
                <div>
                    <h4 class="font-semibold text-slate-900 text-sm">Smart Student Monitoring Platform</h4>
                    <p class="text-xs text-slate-500 mt-0.5">Instructor: Prof. John Doe &bull; Due in 14 days</p>
                </div>
                <span class="px-2.5 py-1 text-xs font-semibold bg-emerald-100 text-emerald-800 rounded-full">In Progress</span>
            </div>
            <div class="p-4 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/30 transition flex items-center justify-between">
                <div>
                    <h4 class="font-semibold text-slate-900 text-sm">Database Optimization Research</h4>
                    <p class="text-xs text-slate-500 mt-0.5">Instructor: Prof. John Doe &bull; Due in 30 days</p>
                </div>
                <span class="px-2.5 py-1 text-xs font-semibold bg-slate-100 text-slate-700 rounded-full">Planning</span>
            </div>
        </div>
    </div>

</div>
@endsection
