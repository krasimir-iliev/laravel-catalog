@extends('layouts.auth')

@section('title', __('Verify Your Email Address'))

@section('content')
{{ __('Before proceeding, please check your email for a verification link.') }}
{{ __('If you did not receive the email') }},
<form action="{{ route('verification.resend') }}" method="POST" class="d-inline">
    @csrf
    <button type="submit" class="btn btn-link p-0 m-0 align-baseline">{{ __('click here to request another') }}</button>.
</form>
@endsection

@if(session('resent'))
    @push('scripts')
    <script type="module">
        Swal.fire({
            icon: 'success',
            text: @json(__('A fresh verification link has been sent to your email address.')),
            confirmButtonText: @json(__('Close')),
            buttonsStyling: false,
            customClass: {
                confirmButton: 'swal2-styled btn btn-primary m-1',
            },
        });
    </script>
    @endpush
@endif
