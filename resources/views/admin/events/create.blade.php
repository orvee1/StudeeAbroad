@extends('admin.layouts.app')

@section('page_title', 'Add event')
@section('breadcrumb', 'Admin / Events / Add')

@section('content')
    <div class="mx-auto max-w-5xl space-y-5">
        <div><a href="{{ route('admin.events.index') }}" class="text-sm font-bold text-emerald-700 hover:underline">← Back to events</a><h2 class="mt-3 text-2xl font-extrabold">Create an event</h2><p class="mt-1 text-sm text-slate-600">Add the date and registration details before publishing.</p></div>
        @include('admin.events._form', ['event' => null, 'types' => $types, 'action' => route('admin.events.store')])
    </div>
@endsection
