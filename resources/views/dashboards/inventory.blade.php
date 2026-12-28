@extends('layouts.app')

@section('title', 'Inventory Manager Dashboard')

@section('page-title', 'Inventory Manager Dashboard')

@section('page-description', 'Manage pharmacy stock, inventory movement and procurement activities.')

@section('content')

@include('dashboards.partials.module-grid', [

    'welcomeTitle' => 'Your inventory management centre.',

    'welcomeDescription' => 'Control stock operations, supplier activities, receiving and transfers across authorized locations.',

    'modules' => [

        [
            'name' => 'Inventory Overview',
            'description' => 'Monitor stock information and inventory records.',
        ],

        [
            'name' => 'Product Catalogue',
            'description' => 'Manage authorized product information.',
        ],

        [
            'name' => 'Supplier Management',
            'description' => 'Maintain supplier information and relationships.',
        ],

        [
            'name' => 'Stock Receiving',
            'description' => 'Record incoming products and stock deliveries.',
        ],

        [
            'name' => 'Stock Transfers',
            'description' => 'Transfer inventory between authorized locations.',
        ],

        [
            'name' => 'Stock Counts',
            'description' => 'Manage stock counting and reconciliation activities.',
        ],

    ],

])

@endsection