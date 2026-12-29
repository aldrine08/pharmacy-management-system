@extends('layouts.app')

@section('title', 'Edit Product')

@section('page-title', 'Edit Product')

@section('page-description', 'Update product information and packaging configuration.')

@section('content')

    @include('products._form', [
        'product' => $product,
        'productUnits' => $productUnits,
        'packagingLocked' => $packagingLocked,
        'formAction' => route('products.update', $product),
        'httpMethod' => 'PUT',
        'submitLabel' => 'Save Product Changes',
    ])

@endsection