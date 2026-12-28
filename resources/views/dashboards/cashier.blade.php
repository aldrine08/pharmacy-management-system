@extends('layouts.app')

@section('title', 'Cashier Dashboard')

@section('page-title', 'Cashier Dashboard')

@section('page-description', 'Your workspace for customer transactions and pharmacy sales.')

@section('content')

@include('dashboards.partials.module-grid', [

    'welcomeTitle' => 'Ready for your sales operations.',

    'welcomeDescription' => 'Access the authorized tools required to serve customers and manage pharmacy transactions.',

    'modules' => [

        [
            'name' => 'Point of Sale',
            'description' => 'Process customer transactions and pharmacy sales.',
        ],

        [
            'name' => 'Product Lookup',
            'description' => 'Search products and check their availability.',
        ],

        [
            'name' => 'Customer Records',
            'description' => 'Access permitted customer information.',
        ],

        [
            'name' => 'Sales History',
            'description' => 'Review authorized sales transaction records.',
        ],

    ],

])

@endsection