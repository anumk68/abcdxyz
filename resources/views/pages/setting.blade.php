@extends('pages.layouts.app')

@section('title', 'Setting')

@section('content')
    <div class="container mt-4">
        <h2>Account Settings</h2>

        <form action="{{ route('expiration_emails.update') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="registered_email" class="form-label">Registered Email</label>
                <input type="email" class="form-control" id="registered_email" name="registered_email"
                    value="{{Session::get('admin_email') }}" readonly>
            </div>

            <div class="mb-3">
                <label for="expiration_emails" class="form-label">Expiration Notification Emails</label>
            
                <textarea class="form-control" id="expiration_emails" name="expiration_emails"
                    rows="4">{{ $notification_emails->pluck('email')->implode(", ") }}</textarea>
                <div class="form-text text-success">You can enter multiple emails separated by commas. (Mail Will Be Sent To <b>Notification Emails</b>)</div>
            </div>

            <!-- //toggle button for autmated email -->
             <div class="mb-3">
                <label for="expiration_emails" class="form-label">Automated Emails <span class="text-success">( {{ $action->automated_email == '1' ? 'Enabled' : 'Disabled' }} )</span></label>
            
                <form action="" method="POST">
                    @csrf
                    <label class="form-check form-switch m-2">
                        <input type="checkbox" name="auto_email_enabled"
                            class="form-check-input" id="auto_email_toggle"
                            {{ $action->automated_email ? 'checked' : '' }}>
                    </label>
                </form>
            </div>

            <button type="submit" class="btn btn-primary">Save Settings</button>
        </form>
    </div>
@endsection