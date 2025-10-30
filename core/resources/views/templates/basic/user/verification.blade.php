@extends($activeTemplate . 'layouts.master')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="p-0 bg--white">
                    <div class="card custom--card">
                        <div class="card-body text-center">
                            <h2>@lang('Please wait as we verify your account')</h2>
                            <p>@lang('We are processing your request and will notify you shortly.')</p>
                            <div class="spinner-border" role="status">
                                <span class="sr-only">@lang('Loading...')</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

<script>
    setInterval(function() {
        fetch('/user/check-kyc-status')
            .then(response => response.json())
            .then(data => {
                if (data.status === 'KYC_VERIFIED') {
                    window.location.href = '/verification'; // Redirect to home if verified
                }
            });
    }, 5000); // Check every 5 seconds
</script>