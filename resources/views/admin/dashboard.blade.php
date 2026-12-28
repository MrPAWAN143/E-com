@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endsection
@section('content')
<div class="px-0 sm:px-0 lg:px-0 py-2 w-full max-w-9xl mx-auto ">
    
    @include('admin.saleData')

</div>
@endsection