@extends('admin.layouts.app')

@section('title', 'Edit infographic or video')
@section('page_title', 'Edit infographic or video')
@section('breadcrumb', 'Website content / Study explainers / Edit')

@section('content')
    <div class="mx-auto max-w-5xl"><form method="POST" action="{{ route('study_resources.update', $resource) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('admin.study-resources.form')</form></div>
@endsection
