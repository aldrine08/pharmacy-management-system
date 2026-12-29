@extends('layouts.app')

@section('title', 'Register Product')

@section('page-title', 'Register New Product')

@section('page-description', 'Add a new product to the pharmacy catalogue.')

@section('content')

    @include('products._form', [
        'product' => null,
        'productUnits' => [],
        'packagingLocked' => false,
        'formAction' => route('products.store'),
        'httpMethod' => 'POST',
        'submitLabel' => 'Register Product',
    ])

@endsection