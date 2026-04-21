
@extends('layouts.app')
@section('header_title','Dashboard')
@section('styles')

@endsection
@section('content')

@if (session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif



@endsection
@section('scripts')


@endsection