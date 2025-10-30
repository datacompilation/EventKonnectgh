@php
    $policyPages = getContent('policy_pages.element', false, null, true);
    $content = getContent('register.content', true);
    $subcategories = App\Models\Subcategory::active()
        ->whereHas('category', function ($q) {
            $q->active();
        })
        ->featured()
        ->hasGigs()
        ->with('sub2categories') // Eager load sub2categories
        ->get();
    $partnerElement = getContent('partner.element', orderById: true);
@endphp
@extends($activeTemplate . 'layouts.app')
@section('panel')
    @if (gs('registration'))
        @push('style')
            <style>
                .avatar img {
                    width: 35px;
                    height: 35px;
                    border-radius: 5px;
                }

                .avatar-preview .profilePicPreview {
                    border-radius: 5px !important;
                }

                .avatar-preview {
                    margin-top: 25px;
                    width: 8rem;
                    height: 8rem;
                    display: block;
                    position: relative;
                    /* border-radius: 50%; */
                }

                .avatar-preview .profilePicPreview {
                    margin-top: 25px;
                    width: 8rem;
                    height: 8rem;
                    border-radius: 15px;
                    display: block;
                    background-size: cover;
                    background-position: center;
                    border-radius: 50%;
                    border: 2px solid hsl(var(--base));
                }

                .avatar-preview .btn--base {
                    width: 40px;
                    height: 40px;
                    border-radius: 50%;
                    position: absolute;
                    padding: 5px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    position: absolute;
                    right: 2px;
                    bottom: 4px;
                    border: 4px solid #fff;
                    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.15);
                }

                .profilePicUpload {
                    font-size: 0;
                    opacity: 0;
                    width: 0;
                }

                .nicEdit-main {
                    outline: none !important;
                    width: 100% !important
                }

                .nicEdit-custom-main {
                    border-right-color: #cacaca73 !important;
                    border-bottom-color: #cacaca73 !important;
                    border-left-color: #cacaca73 !important;
                    border-radius: 0 0 5px 5px !important;
                    width: 100% !important;
                }

                .nicEdit-panelContain {
                    border-color: #cacaca73 !important;
                    border-radius: 5px 5px 0 0 !important;
                    background-color: #fff !important
                }

                .nicEdit-buttonContain div {
                    background-color: #fff !important;
                    border: 0 !important;
                }

                .hr-text {
                    width: 100%;
                    text-align: center;
                    border-bottom: 1px solid #ccc;
                    line-height: 0.1em;
                    margin: 20px 0 30px;
                    color: hsl(var(--black) / 0.7);
                }

                .hr-text span {
                    background: #fff;
                    /* line ke upar background cover */
                    padding: 0 10px;
                }
            </style>
        @endpush
        <section class="account">
            <div class="account__inner">
                <div class="account-left bg-img"
                    data-background-image="{{ frontendImage('register', @$content->data_values->image, '640x960') }}">
                    <div class="account-left__content">
                        <h2 class="account-left__title">
                            {{ __($content->data_values->heading) }}
                        </h2>
                        <p class="account-left__desc">
                            {{ __($content->data_values->subheading) }}
                        </p>
                        <ul class="tag-list">
                            @foreach ($subcategories as $subcategory)
                                <li class="tag-list__item">
                                    <a class="tag-list__link" href="{{ route('gig.subcategories', $subcategory->id) }}">
                                        {{ __($subcategory->name) }}
                                    </a>
                                    @if ($subcategory->sub2categories->count())
                                        <!-- Check if there are sub2categories -->
                                        <ul class="sub2category-list">
                                            @foreach ($subcategory->sub2categories as $sub2category)
                                                <li class="sub2category-list__item">
                                                    <a class="sub2category-list__link"
                                                        href="{{ route('gig.sub2categories', $sub2category->id) }}">
                                                        {{ __($sub2category->name) }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                        <div class="brand__inner py-20">
                            <div class="brand__logos-wrapper">
                                <div class="brand__logos brand__slider-two">
                                    @foreach ($partnerElement as $partner)
                                        <img src="{{ frontendImage('partner', @$partner->data_values->image, '160x30') }}"
                                            alt="@lang('image')">
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="account-right">
                    <div class="account-right__body">
                        <div class="account-right__header">
                            <a class="account-right__logo logo" href="{{ route('home') }}">
                                <img src="{{ siteLogo('dark') }}" alt="@lang('logo')">
                            </a>

                            <p class="account-right__member-text">
                                @lang(' Already have an account?') <a href="{{ route('user.login') }}"><span
                                        class="underline">@lang('Sign In')</span></a>
                            </p>
                        </div>
                        <div class="account-right__content">
                            <form class="account-form verify-gcaptcha disableSubmission"
                                action="{{ route('user.register') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-12">
                                        <div class="section-heading">
                                            <h3 class="account-right__title section-heading__title " data-break="-1"
                                                data-length="1">
                                                {{ __(@$content->data_values->title) }}
                                            </h3>
                                            <p class="account-right__title__desc">
                                                {{ __(@$content->data_values->subtitle) }}
                                            </p>
                                        </div>
                                        @include($activeTemplate . 'partials.social_login')
                                    </div>
                                </div>
                                @php
                                    $portfolioImage = getImage(
                                        getFilePath('userPortfolio'),
                                        getFileSize('userPortfolio'),
                                    );
                                @endphp
                                <div class="row">
                                    <div class="col-lg-6 col-md-12 col-sm-6 form-group">
                                        <label class="form--label required" for="firstname">@lang('First Name')</label>
                                        <input class="form--control" id="firstname" name="firstname" type="text"
                                            value="{{ old('firstname') }}" required>
                                    </div>

                                    <div class="col-lg-6 col-md-12 col-sm-6 form-group">
                                        <label class="form--label required" for="lastname">@lang('Last Name')</label>
                                        <input class="form--control" id="lastname" name="lastname" type="text"
                                            value="{{ old('lastname') }}" required>
                                    </div>

                                    <div class="col-lg-6 col-md-12 col-sm-6 form-group">
                                        <label class="form--label required" for="email">@lang('Email Address')</label>
                                        <input class="form--control checkUser" id="email" name="email" type="text"
                                            value="{{ old('email') }}" required>
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-6 form-group">
                                        <label class="form--label required" for="videos">@lang('Video')

                                            <span data-bs-toggle="tooltip" data-bs-html="true" data-bs-theme="light"
                                                title="
            <ul style='list-style:disc; margin-left:18px; padding-left:0;'>
                <li>Tell us about yourself</li>
                <li>What do you do? How many years have you been in business?</li>
                <li>How many people have you served?</li>
            </ul>
        ">
                                                <i class="fas fa-info-circle text-muted" style="cursor:pointer;"></i>
                                            </span>
                                        </label>
                                        <input class="form--control" id="video" name="video" type="file"
                                            accept="video/*" value="{{ old('video') }}" required>
                                    </div>
                                    <div class="hr-text">Portfolio Details</div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                                        <label class="form--label required">@lang('Portfolio Title')</label>
                                        <input class="form--control" name="title" type="text" required>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 form-group">
                                        <div class="profile-thumb-wrapper">
                                            <div class="profile-thumb justify-content-center">
                                                <div class="avatar-preview">
                                                    <div class="profilePicPreview"
                                                        style="background-image: url({{ $portfolioImage }});">
                                                    </div>
                                                    <div class="avatar-edit">
                                                        <input class="profilePicUpload" id="profilePicUpload1"
                                                            name="image" type='file' accept=".png, .jpg, .jpeg" />
                                                        <label class="btn btn--base mb-0" for="profilePicUpload1"><i
                                                                class="la la-camera"></i></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-8 col-md-8 col-sm-6 form-group">
                                        <label class="form--label required">@lang('Portfolio Description')</label>
                                        <textarea class="form--control nicEdit" name="description"></textarea>
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-6 form-group">
                                        <label class="form--label required">Document Type</label>
                                        <select name="document_type" class="form--control" required>
                                            <option value="">Select Document Type</option>
                                            <option value="ghana_card">Ghana Card</option>
                                            <option value="Passport">Passport</option>
                                            <option value="Driving License">Driving License</option>
                                            <option value="voter_id">Voter's ID</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-6 form-group">
                                        <label class="form--label required">Document Number</label>
                                        <input type="text" name="document_number" class="form--control" required>
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-6 form-group">
                                        <label class="form--label required">Document Front Image</label>
                                        <input type="file" name="document_front" accept="image/*"
                                            class="form--control" required>
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-6 form-group">
                                        <label class="form--label required">Document Back Image</label>
                                        <input type="file" name="document_back" accept="image/*"
                                            class="form--control" required>
                                    </div>

                                    <div class="col-lg-6 col-md-12 col-sm-6 form-group">
                                        <label class="form--label required" for="your-password">@lang('Password')</label>
                                        <div class="position-relative">
                                            <input
                                                class="form--control @if (gs('secure_password')) secure-password @endif"
                                                id="your-password" name="password" type="password">
                                            <div class="password-show-hide fas toggle-password fa-eye-slash"
                                                id="#your-password"></div>
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-md-12 col-sm-6 form-group">
                                        <label class="form--label required"
                                            for="confirm-password">@lang('Confirm Password')</label>
                                        <div class="position-relative">
                                            <input class="form--control" id="confirm-password"
                                                name="password_confirmation" type="password">
                                            <div class="password-show-hide fas toggle-password fa-eye-slash"
                                                id="#confirm-password"></div>
                                        </div>
                                    </div>

                                    <x-captcha />

                                    <div class="col-md-12 form-group">
                                        <div class="form--check">
                                            <input class="form-check-input" id="policy-privacy" name="agree"
                                                type="checkbox" @checked(old('agree')) required>

                                            <label class="form-check-label" for="policy-privacy">
                                                @lang('By proceeding, you agree to the')
                                                @foreach ($policyPages as $policy)
                                                    <a class="link" href="{{ route('policy.pages', $policy->slug) }}"
                                                        target="_blank">{{ __($policy->data_values->title) }}</a>
                                                    @if (!$loop->last)
                                                        ,
                                                    @endif
                                                @endforeach
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-md-12 form-group">
                                        <button class="w-100 btn btn--base" id="recaptcha" type="submit">
                                            @lang('Sign Up')
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="modal" id="existModalCenter">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body p-4">
                        <div class="d-flex justify-content-between">
                            <h5 class="mb-0">@lang('You are with us')</h5>
                            <button class="btn-close" data-bs-dismiss="modal" type="button"></button>
                        </div>
                        <p class="py-3">@lang('You already have an account please Login')</p>
                        <div class="text-end">
                            <button class="btn btn-dark btn--sm" data-bs-dismiss="modal"
                                type="button">@lang('Close')</button>
                            <a class="btn btn--base btn--sm" href="{{ route('user.login') }}">@lang('Login')</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        @include($activeTemplate . 'partials.registration_disabled')
    @endif
@endsection

@if (gs('registration'))
    @push('style-lib')
        <link href="{{ asset($activeTemplateTrue . 'css/main.css') }}" rel="stylesheet">
    @endpush

    @push('script-lib')
        @if (gs('secure_password'))
            <script src="{{ asset('assets/global/js/secure_password.js') }}"></script>
        @endif
        @include($activeTemplate . 'partials.script_lib')
        <script src="{{ asset($activeTemplateTrue . 'js/nicEdit.js') }}"></script>
    @endpush

    @push('script')
        <script>
            "use strict";
            (function($) {

                bkLib.onDomLoaded(function() {
                    $(".nicEdit").each(function(index) {
                        $(this).attr("id", "nicEditor" + index);
                        new nicEditor({
                            fullPanel: true
                        }).panelInstance('nicEditor' + index, {
                            hasPanel: true
                        });
                        $('.nicEdit-main').parent('div').addClass('nicEdit-custom-main')
                        $('.nicEdit-panelContain').parent('div').addClass('panel-custom-width')
                    });
                });
                $('.checkUser').on('focusout', function(e) {
                    var url = "{{ route('user.checkUser') }}";
                    var value = $(this).val();
                    var token = '{{ csrf_token() }}';

                    var data = {
                        email: value,
                        _token: token
                    }

                    $.post(url, data, function(response) {
                        if (response.data != false) {
                            $('#existModalCenter').modal('show');
                        }
                    });
                });
                //image preview
                function proPicURL(input) {
                    if (input.files && input.files[0]) {
                        var reader = new FileReader();
                        reader.onload = function(e) {
                            var preview = $(input).parents('.profile-thumb').find('.profilePicPreview');
                            $(preview).css('background-image', 'url(' + e.target.result + ')');
                            $(preview).addClass('has-image');
                            $(preview).hide();
                            $(preview).fadeIn(650);
                        }
                        reader.readAsDataURL(input.files[0]);
                    }
                }
                $(".profilePicUpload").on('change', function() {
                    proPicURL(this);
                });
            })(jQuery);

            document.addEventListener('DOMContentLoaded', function() {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                tooltipTriggerList.map(function(el) {
                    return new bootstrap.Tooltip(el)
                })
            })
        </script>
    @endpush
@endif
