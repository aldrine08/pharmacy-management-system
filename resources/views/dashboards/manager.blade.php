@extends('layouts.app')

@section('title', 'Pharmacy Manager Dashboard')

@section('page-title', 'Pharmacy Manager Dashboard')

@section('page-description', 'Manage pharmacy operations and oversee daily business activities.')

@section('content')

@include('dashboards.partials.module-grid', [

    'welcomeTitle' => 'Your pharmacy operations centre.',

    'welcomeDescription' => 'Oversee staff activities, inventory operations, purchasing and sales performance.',

    'modules' => [

        [
            'name' => 'Staff Oversight',
            'description' => 'Monitor pharmacy staff and their responsibilities.',
        ],

        [
            'name' => 'Product Catalogue',
            'description' => 'Oversee product information and classifications.',
        ],

        [
            'name' => 'Inventory Management',
            'description' => 'Monitor stock levels and inventory movements.',
        ],

        [
            'name' => 'Purchasing',
            'description' => 'Oversee supplier orders and stock procurement.',
        ],

        [
            'name' => 'Sales Oversight',
            'description' => 'Monitor sales operations and transactions.',
        ],

        [
            'name' => 'Business Reports',
            'description' => 'Review operational and performance reports.',
        ],

    ],

])

@endsection