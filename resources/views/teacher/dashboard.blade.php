@extends('layouts.teacher')

@section('title', 'Teacher Dashboard - Project Management')

@section('content')
<div class="space-y-6">

    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-amber-600 to-amber-700 rounded-2xl p-6 text-white shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-800 text-amber-100 mb-2">
                Teacher / Instructor Portal
            </div>
            <h2 class="text-2xl font-bold">Welcome, {{ $user->name }}</h2>
            <p class="text-amber-100 text-sm mt-1">Assign projects, review milestones, and monitor student progress.</p>
        </div>
        <div class="text-sm bg-white/10 backdrop-blur-sm px-4 py-2 rounded-xl border border-white/20">
            Role: <span class="font-bold uppercase tracking-wider">{{ $user->role }}</span>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Assigned Projects</p>
            <p class="text-2xl font-bold text-slate-900 mt-1">8</p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Monitored Students</p>
            <p class="text-2xl font-bold text-slate-900 mt-1">42</p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Pending Reviews</p>
            <p class="text-2xl font-bold text-amber-600 mt-1">5</p>
        </div>
    </div>

    <!-- Teacher Tools -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h3 class="text-lg font-bold text-slate-900 mb-4">Instructor Actions</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="p-4 rounded-xl border border-slate-200 hover:border-amber-300 hover:bg-amber-50/50 transition cursor-pointer">
                <h4 class="font-semibold text-slate-900 text-sm">Create New Project</h4>
                <p class="text-xs text-slate-500 mt-1">Define project scope, deadlines, and deliverables.</p>
            </div>
            <div class="p-4 rounded-xl border border-slate-200 hover:border-amber-300 hover:bg-amber-50/50 transition cursor-pointer">
                <h4 class="font-semibold text-slate-900 text-sm">Assign Teams & Students</h4>
                <p class="text-xs text-slate-500 mt-1">Assign students to projects and track individual contributions.</p>
            </div>
            <div class="p-4 rounded-xl border border-slate-200 hover:border-amber-300 hover:bg-amber-50/50 transition cursor-pointer">
                <h4 class="font-semibold text-slate-900 text-sm">Grade Submissions</h4>
                <p class="text-xs text-slate-500 mt-1">Review student progress reports and provide feedback.</p>
            </div>
        </div>
    </div>

</div>
@endsection
