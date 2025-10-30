@extends($activeTemplate . 'layouts.master')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card custom--card">
                    <div class="card-header">
                        <h5 class="card-title">@lang('Ghana Card Verification')</h5>
                    </div>
                    <div class="card-body">
                        @if (!auth()->user()->kyc)
                            <form action="{{ route('user.kyc.submit') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group mb-3">
                                    <label>Document Type </label>
                                    <select name="document_type" class="form-control" required>
                                        <option value="">Select Document Type</option>
                                        <option value="ghana_card">Ghana Card</option>
                                        <option value="Passport">Passport</option>
                                        <option value="Driving License">Driving License</option>
                                        <option value="voter_id">Voter's ID</option>
                                    </select>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Document Number</label>
                                    <input type="text" name="document_number" class="form-control" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Document Front Image</label>
                                    <input type="file" name="document_front" accept="image/*" class="form-control"
                                        required>
                                </div>

                                <div class="form-group mb-3">
                                    <label>Document Back Image</label>
                                    <input type="file" name="document_back" accept="image/*" class="form-control"
                                        required>
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn--base h-45 w-100">@lang('Submit')</button>
                                </div>
                            </form>
                        @else
                            <p>KYC submitted. Please wait for verification</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
