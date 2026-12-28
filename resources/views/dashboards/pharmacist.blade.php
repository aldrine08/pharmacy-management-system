@extends('layouts.app')

@section('title', 'Pharmacist Dashboard')

@section('page-title', 'Pharmacist Dashboard')

@section('page-description', 'Your workspace for pharmacy products and professional operations.')

@section('content')

@include('dashboards.partials.module-grid', [

    'welcomeTitle' => 'Welcome to your pharmacy workspace.',

    'welcomeDescription' => 'Access the pharmacy tools required for product information, stock visibility and authorized sales operations.',

    'modules' => [

        [
            'name' => 'Product Catalogue',
            'description' => 'View registered pharmacy products and their details.',
        ],

        [
            'name' => 'Batch & Expiry Tracking',
            'description' => 'Review product batch information and expiry dates.',
        ],

        [
            'name' => 'Stock Availability',
            'description' => 'Check available stock at authorized locations.',
        ],

        [
            'name' => 'Sales Operations',
            'description' => 'Access authorized pharmacy sales functionality.',
        ],

        [
            'name' => 'Customer Records',
            'description' => 'Access permitted customer information.',
        ],

    ],

])

@endsection