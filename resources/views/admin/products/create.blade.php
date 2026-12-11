@extends('admin.layouts.layout')

@section('title', 'Add Product')

@section('content')
    <div class="flex items-center flex-wrap justify-between gap20 mb-27">
        <h3>Add Product</h3>
        <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
            <li><a href="{{ route('admin.dashboard') }}"><div class="text-tiny">Dashboard</div></a></li>
            <li><i class="icon-chevron-right"></i></li>
            <li><a href="{{ route('admin.products') }}"><div class="text-tiny">Products</div></a></li>
            <li><i class="icon-chevron-right"></i></li>
            <li><div class="text-tiny">Add product</div></li>
        </ul>
    </div>

    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.products.store') }}">
        @csrf
        
        @include('admin.products._form')
    </form>
@endsection
