<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Panel</title>
    <link rel="stylesheet" href="{{ asset('assets/css/landing-page.css') }}">
</head>
<body>
    <div class="container">
         @php
                $user = \Auth::user()->id;
                $token = hash_hmac('sha256', Auth::id(), env('APP_KEY'));
                $accountUrl = env('ACCOUNT_MANAGE_URL') . "/users/{$user}/login-with-account?token={$token}";
                $accountManageUrl = env('ACCOUNT_MANAGE_DETAILS_URL') . "/users/{$user}/login-with-account-details?token={$token}";
                $invoiceManageUrl = env('INVOICE_MANAGE_URL') . "/users/{$user}/login-with-invoice?token={$token}";
        @endphp
        
        <div class="button-grid">
            <a href="{{ $accountUrl }}" class="btn btn-primary"><h3>Account Manage</h3></a>
           
            <a href="{{ $accountManageUrl }}" class="btn btn-secondary"><h3>Account Details</h3></a>
            
            <a href="{{ $invoiceManageUrl }}" class="btn btn-accent"><h3>Invoice</h3></a>

            <form method="POST" action="{{ route('logout') }}" class="btn btn-danger">
                @csrf
                <button type="submit" style="background: none; border: none; width: 100%; height: 100%; cursor: pointer; text-align: center;"><h3>Logout</h3></button>
            </form>
                
        </div>
    </div>
</body>
</html>