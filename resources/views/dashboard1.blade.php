@extends('layouts.main')
@section('page-title', 'Dashboard')
@section('content')
@php
    $user = \Auth::user()->id;
@endphp
    <div class="row">
        <div class="col-md-6">
            <div class="stats-card">
              @php
                    $token = hash_hmac('sha256', Auth::id(), env('APP_KEY'));
                    $accountUrl = env('ACCOUNT_MANAGE_URL') . "/users/{$user}/login-with-account?token={$token}";
                @endphp

                <a href="{{ $accountUrl }}" class="btn btn-primary">Account Manage</a>
            </div>
        </div>
    </div>
     <div class="row mt-3">
        <div class="col-md-6">
            <div class="stats-card">
              @php
                    $token = hash_hmac('sha256', Auth::id(), env('APP_KEY'));
                    $accountManageUrl = env('ACCOUNT_MANAGE_DETAILS_URL') . "/users/{$user}/login-with-account-details?token={$token}";
                @endphp

               <a href="{{ $accountManageUrl }}" class="btn btn-secondary">Account Details</a>
            </div>
        </div>
    </div>
     <div class="row mt-3">
        <div class="col-md-6">
            <div class="stats-card">
              @php
                    $token = hash_hmac('sha256', Auth::id(), env('APP_KEY'));
                    $invoiceManageUrl = env('INVOICE_MANAGE_URL') . "/users/{$user}/login-with-invoice?token={$token}";
                @endphp
               <a href="{{ $invoiceManageUrl }}" class="btn btn-warning">Invoice Manage</a>
            </div>
        </div>
    </div>
@endsection
