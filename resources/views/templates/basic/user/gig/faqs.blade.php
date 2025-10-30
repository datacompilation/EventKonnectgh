@extends($activeTemplate . 'layouts.gig')
@section('gig-page')
    <form id="FAQForm">
        <div class="row gy-4">
            @if (!$gig->faqs)
                <div class="col-lg-4 col-md-6 faq-item">
                    <div class="form-group">
                        <label class="form--label">@lang('Question')</label>
                        <input class="form--control" name="question[]" type="text" required>
                    </div>
                    <div class="form-group">
                        <label class="form--label">@lang('Answer')</label>
                        <textarea class="form--control" name="answer[]" required></textarea>
                    </div>
                    <button class="btn btn--danger btn--sm remove-btn w-100" type="button" disabled>@lang('Remove')</button>
                </div>
            @endif
            @foreach ($gig->faqs->question ?? [] as $key => $faq)
                <div class="col-lg-4 col-md-6 faq-item">
                    <div class="form-group">
                        <label class="form--label">@lang('Question')</label>
                        <input class="form--control" name="question[]" type="text" value="{{ $gig->faqs->question[$key] }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form--label">@lang('Answer')</label>
                        <textarea class="form--control" name="answer[]" required>{{ $gig->faqs->answer[$key] }}</textarea>
                    </div>
                    <button class="btn btn--danger btn--sm w-100 remove-btn" type="button">@lang('Remove')</button>
                </div>
            @endforeach
            <div class="col-lg-4 col-md-6 addFaqArea">
                <div class="add-new-faq addNewFAQ">
                    <div class="add-new-faq-box">
                        <i class="las la-plus-circle"></i>
                        <p>@lang('Add New')</p>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!--<div class="text-end mt-3">-->
    <!--    <button type="button" class="btn btn--base" id="saveAndContinue">@lang('Save & Continue')</button>-->
    <!--</div>-->
@endsection

@push('script')
    <script>
        (function($) {
            "use strict";

            // Function to disable or enable the remove button
            function disableRemoveFaq() {
                if ($('.faq-item').length == 1) {
                    $('.remove-btn').attr('disabled', true);
                } else {
                    $('.remove-btn').removeAttr('disabled');
                }
            }

            // Initial call to disable or enable the remove button
            disableRemoveFaq();

            // Add new FAQ item
            $('.addNewFAQ').on('click', function() {
                $(".addFaqArea").before(`
                    <div class="col-lg-4 col-md-6 faq-item">
                        <div class="form-group">
                            <label class="form--label">@lang('Question')</label>
                            <input type="text" name="question[]" class="form--control" required>
                        </div>
                        <div class="form-group">
                            <label class="form--label">@lang('Answer')</label>
                            <textarea name="answer[]" class="form--control" required></textarea>
                        </div>
                        <button type="button" class="btn btn--danger btn--sm w-100 remove-btn">@lang('Remove')</button>
                    </div>
                `);
                disableRemoveFaq();
            });

            // Remove FAQ item
            $(document).on('click', '.remove-btn', function() {
                $(this).closest('.faq-item').remove();
                disableRemoveFaq();
            });

            // Submit the form via AJAX
            $('#saveAndContinue').on('click', function() {
                var btnAfterSubmit = `<div class="spinner-border spinner-border-sm"></div> @lang('Saving')...`;
                var btnName = `@lang('Save & Continue') <i class="las la-angle-right"></i>`;
                var btn = $(this);
                btn.html(btnAfterSubmit);
                btn.attr('disabled', true);

                var formData = new FormData($('#FAQForm')[0]);
                var url = '{{ route('user.gig.store.faqs', $gig->id) }}';
                var token = '{{ csrf_token() }}';
                formData.append('_token', token);

                $.ajax({
                    url: url,
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            if (!response.is_update) {
                                window.location.href = response.redirect_url;
                            } else {
                                notify('success', '@lang("Gig FAQs updated successfully")');
                                btn.html(btnName);
                                btn.removeAttr('disabled');
                            }
                        } else {
                            notify('error', response.message);
                            btn.html(btnName);
                            btn.removeAttr('disabled');
                        }
                    },
                    error: function(xhr, status, error) {
                        notify('error', error);
                        btn.html(btnName);
                        btn.removeAttr('disabled');
                    }
                });
            });

        })(jQuery);
    </script>
@endpush