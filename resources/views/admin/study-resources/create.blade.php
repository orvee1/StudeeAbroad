@extends('admin.layouts.app')

@section('title', 'Add infographic or video')
@section('page_title', 'Add infographic or video')
@section('breadcrumb', 'Website content / Study explainers / Add')

@section('content')
    <div class="mx-auto max-w-5xl"><form method="POST" action="{{ route('study_resources.store') }}" enctype="multipart/form-data">@csrf @include('admin.study-resources.form')</form></div>
@endsection
