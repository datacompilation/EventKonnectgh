@extends('admin.layouts.app')
@section('panel')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    @if($user->kyc_data)
                        <ul class="list-group">
                          @foreach($user->kyc_data as $val)
                          @continue(!$val->value)
                          <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{__($val->name)}}
                            <span>
                              @if($val->type == 'file')
                                    @if($val->value)
                                        <a href="#" class="file-preview" data-file-url="{{ route('admin.download.attachment', encrypt(getFilePath('verify').'/'.$val->value)) }}" data-file-type="{{ pathinfo($val->value, PATHINFO_EXTENSION) }}">
                                            <i class="fa-regular fa-file"></i> @lang('Attachment')
                                        </a>
                                    @else
                                        @lang('No File')
                                    @endif
                                @else
                                    <p>{{ __($val->value) }}</p>
                                @endif
                            </span>
                          </li>
                          @endforeach
                        </ul>
                        @else
                        <h5 class="text-center">@lang('KYC data not found')</h5>
                    @endif

                    @if($user->kv == Status::KYC_UNVERIFIED)
                    <div class="my-3">
                        <h6>@lang('Rejection Reason')</h6>
                        <p>{{ $user->kyc_rejection_reason }}</p>
                    </div>
                    @endif

                    @if($user->kv == Status::KYC_PENDING)
                    <div class="d-flex flex-wrap justify-content-end mt-3">
                        <button class="btn btn-outline--danger me-3" data-bs-toggle="modal" data-bs-target="#kycRejectionModal"><i class="las la-ban"></i>@lang('Reject')</button>
                        <button class="btn btn-outline--success confirmationBtn" data-question="@lang('Are you sure to approve this documents?')" data-action="{{ route('admin.users.kyc.approve', $user->id) }}"><i class="las la-check"></i>@lang('Approve')</button>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal for File Preview -->
<div class="modal fade" id="filePreviewModal" tabindex="-1" aria-labelledby="filePreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="filePreviewModalLabel">@lang('File Preview')</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="previewContainer">
                    <img id="imagePreview" style="display: none; width: 100%;" />
                    <iframe id="pdfPreview" style="display: none; width: 100%; height: 400px;" frameborder="0"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>


    <div id="kycRejectionModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Reject KYC Documents')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="las la-times"></i>
                    </button>
                </div>
                <form action="{{ route('admin.users.kyc.reject', $user->id) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-primary p-3">
                            @lang('If you reject these documents, the user will be able to re-submit new documents and these documents will be replaced by new documents.')
                        </div>

                        <div class="form-group">
                            <label>@lang('Rejection Reason')</label>
                            <textarea class="form-control" name="reason" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn--primary h-45 w-100">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const filePreviewLinks = document.querySelectorAll('.file-preview');

        filePreviewLinks.forEach(link => {
            link.addEventListener('click', function (event) {
                event.preventDefault();
                const fileUrl = this.getAttribute('data-file-url');
                const fileType = this.getAttribute('data-file-type');
                const imagePreview = document.getElementById('imagePreview');
                const pdfPreview = document.getElementById('pdfPreview');
                const previewContainer = document.getElementById('previewContainer');

                // Reset previews
                imagePreview.style.display = 'none';
                pdfPreview.style.display = 'none';

                // Determine file type and set the appropriate preview
                if (fileType === 'pdf') {
                    pdfPreview.src = fileUrl;
                    pdfPreview.style.display = 'block';
                } else if (['jpg', 'jpeg', 'png', 'gif'].includes(fileType)) {
                    imagePreview.src = fileUrl;
                    imagePreview.style.display = 'block';
                }

                // Show the modal
                const filePreviewModal = new bootstrap.Modal(document.getElementById('filePreviewModal'));
                filePreviewModal.show();
            });
        });
    });
</script>
