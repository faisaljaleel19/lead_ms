@extends('Admin.Layouts.root')
@section('page_title', 'View Request Lead')
@section('main_content')
    <!--begin::Content wrapper-->
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar pt-5">
            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex align-items-stretch">
                <!--begin::Toolbar wrapper-->
                <div class="app-toolbar-wrapper d-flex flex-stack flex-wrap gap-4 w-100">
                    <!--begin::Page title-->
                    <div class="page-title d-flex flex-column gap-1 me-3 mb-2">
                        <!--begin::Title-->
                        <h1 class="page-heading d-flex flex-column justify-content-center text-dark fw-bolder fs-1 lh-0">View Request of Lead Creation</h1>
                        <!--end::Title-->
                    </div>
                    <!--end::Page title-->
                </div>
                <!--end::Toolbar wrapper-->
            </div>
            <!--end::Toolbar container-->
        </div>
        <!--end::Toolbar-->
        <!--begin::Content-->
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <!--begin::Content container-->
            <div id="kt_app_content_container" class="app-container container-fluid">
                <!--begin::Invoice 2 main-->
                <div class="card">
                    <!--begin::Body-->
                    <div class="card-body p-lg-20">
                        <!--begin::Layout-->
                        <div class="d-flex flex-column flex-xl-row">
                            <!--begin::Content-->
                            <div class="flex-lg-row-fluid me-xl-18 mb-10 mb-xl-0">
                                <!--begin::Invoice 2 content-->
                                <div class="mt-n1">
                                    <!--begin::Wrapper-->
                                    <div class="m-0">
                                        <!--begin::Label-->
                                        <div class="fw-bold fs-3 text-gray-800 mb-8">Request ID #{{ $getRequestData->id }}</div>
                                        <!--end::Label-->
                                        <!--begin::Row-->
                                        <div class="row g-5 mb-12">
                                            <!--end::Col-->
                                            <div class="col-sm-6">
                                                <!--end::Label-->
                                                <div class="fw-semibold fs-7 text-gray-600 mb-1">Reason for Creation:</div>
                                                <!--end::Label-->
                                                <!--end::Text-->
                                                <div class="fw-bold fs-6 text-gray-800">{{ $getRequestData->reason_for_creation }}</div>
                                                <!--end::Text-->
                                            </div>
                                            <!--end::Col-->
                                            <!--end::Col-->
                                            <div class="col-sm-6">
                                                <!--end::Label-->
                                                <div class="fw-semibold fs-7 text-gray-600 mb-1">First Name:</div>
                                                <!--end::Label-->
                                                <!--end::Text-->
                                                <div class="fw-bold fs-6 text-gray-800">{{ $getRequestData->first_name }}</div>
                                                <!--end::Text-->
                                            </div>
                                            <!--end::Col-->
                                            <!--end::Col-->
                                            <div class="col-sm-6">
                                                <!--end::Label-->
                                                <div class="fw-semibold fs-7 text-gray-600 mb-1">Last Name:</div>
                                                <!--end::Label-->
                                                <!--end::Text-->
                                                <div class="fw-bold fs-6 text-gray-800">{{ $getRequestData->last_name }}</div>
                                                <!--end::Text-->
                                            </div>
                                            <!--end::Col-->

                                            <!--end::Col-->
                                            <div class="col-sm-6">
                                                <!--end::Label-->
                                                <div class="fw-semibold fs-7 text-gray-600 mb-1">Email:</div>
                                                <!--end::Label-->
                                                <!--end::Text-->
                                                <div class="fw-bold fs-6 text-gray-800">{{ $getRequestData->email }}</div>
                                                <!--end::Text-->
                                            </div>
                                            <!--end::Col-->

                                            <!--end::Col-->
                                            <div class="col-sm-6">
                                                <!--end::Label-->
                                                <div class="fw-semibold fs-7 text-gray-600 mb-1">Phone No.:</div>
                                                <!--end::Label-->
                                                <!--end::Text-->
                                                <div class="fw-bold fs-6 text-gray-800">{{ $getRequestData->phone_no }}</div>
                                                <!--end::Text-->
                                            </div>
                                            <!--end::Col-->

                                            <div class="col-sm-6">
                                                <!--end::Label-->
                                                <div class="fw-semibold fs-7 text-gray-600 mb-1">Country:</div>
                                                <!--end::Label-->
                                                <!--end::Text-->
                                                <div class="fw-bold fs-6 text-gray-800">{{ $getRequestData->country }}</div>
                                                <!--end::Text-->
                                            </div>
                                            <!--end::Col-->

                                            <div class="col-sm-6">
                                                <!--end::Label-->
                                                <div class="fw-semibold fs-7 text-gray-600 mb-1">Lead Category:</div>
                                                <!--end::Label-->
                                                <!--end::Text-->
                                                <div class="fw-bold fs-6 text-gray-800">{{ $getRequestData->lead_category }}</div>
                                                <!--end::Text-->
                                            </div>
                                            <!--end::Col-->
                                            @if($getRequestData->ls_status_message != null)
                                            <!--begin::Label-->
                                            <div class="fw-bold fs-3 text-gray-800 my-4">Lead Creation Details</div>
                                            <!--end::Label-->
                                            <div class="row g-5 mb-12">
                                                <!--end::Col-->
                                                <div class="col-sm-6">
                                                    <!--end::Label-->
                                                    <div class="fw-semibold fs-7 text-gray-600 mb-1">Lead Creation Status:</div>
                                                    <!--end::Label-->
                                                    <!--end::Text-->
                                                    <div class="fw-bold fs-6 text-gray-800">{{ $getRequestData->ls_status_message }}</div>
                                                    <!--end::Text-->
                                                </div>
                                                <!--end::Col-->
                                                <!--end::Col-->
                                                <div class="col-sm-6">
                                                    <!--end::Label-->
                                                    <div class="fw-semibold fs-7 text-gray-600 mb-1">Lead Owner:</div>
                                                    <!--end::Label-->
                                                    <!--end::Text-->
                                                    <div class="fw-bold fs-6 text-gray-800">{{ $getRequestData->requestedBy->name }}</div>
                                                    <!--end::Text-->
                                                </div>
                                                <!--end::Col-->
                                            </div>
                                            @endif

                                        </div>
                                        <!--end::Row-->
                                    </div>
                                    <!--end::Wrapper-->
                                </div>
                                <!--end::Invoice 2 content-->
                            </div>
                            <!--end::Content-->
                            <!--begin::Sidebar-->
                            <div class="m-0">
                                <!--begin::Invoice 2 sidebar-->
                                <div class="d-print-none border border-dashed border-gray-300 card-rounded h-lg-100 min-w-md-350px p-9 bg-lighten">
                                    <!--begin::Labels-->
                                    @php
                                        if($getRequestData->request_status === 'Approved')
                                        {
                                            $design = 'success';
                                            $status = 'Approved';
                                        }
                                        elseif($getRequestData->request_status === 'Rejected')
                                        {
                                            $design = 'danger';
                                            $status = 'Rejected';
                                        }
                                        elseif($getRequestData->request_status === 'Requested')
                                        {
                                            $design = 'info';
                                            $status = 'Requested';
                                        }
                                        else
                                        {
                                            $design = 'warning';
                                            $status = 'Unknown';
                                        }
                                    @endphp
                                    <div class="mb-8">
                                        <div class="fw-semibold text-gray-600 fs-7">Requested Date:</div>
                                        <div class="fw-bold text-gray-800 fs-6">{{ \Carbon\Carbon::parse($getRequestData->created_at)->format('D, d M Y H:i:s') }}</div>
                                    </div>
                                    <div class="mb-8">
                                        <div class="fw-semibold text-gray-600 fs-7">Requested By:</div>
                                        <div class="fw-bold text-gray-800 fs-6">{{ $getRequestData->requestedBy->name }}</div>
                                    </div>
                                    <div class="mb-8">
                                        <div class="fw-semibold text-gray-600 fs-7">Request Status:</div>
                                        <span class="badge badge-light-{{ $design }} me-2">{{ $status }}</span>
                                    </div>
                                    <div class="mb-8">
                                        <div class="fw-semibold text-gray-600 fs-7">Approved By:</div>
                                        <div class="fw-bold text-gray-800 fs-6">{{ $getRequestData->approvedBy->name ?? 'N/A' }}</div>
                                    </div>
                                    <!--end::Labels-->
                                </div>
                                <!--end::Invoice 2 sidebar-->
                            </div>
                            <!--end::Sidebar-->
                        </div>
                        <!--end::Layout-->
                    </div>
                    <!--end::Body-->
                </div>
                @can('lead_creation_request_update')
                @if($getRequestData->request_status == 'Requested')
                <div class="card card-flush py-4 mt-3" id="update_status_section">
                    <!--begin::Card header-->
                    <div class="card-header">
                        <div class="card-title">
                            <h2>Update Create Lead Request</h2>
                        </div>
                    </div>
                    <!--end::Card header-->

                    <!--begin::Card body-->
                    <div class="card-body pt-0">
                        <!--begin::Billing address-->
                        <div class="d-flex flex-column gap-5 gap-md-7">
                            <form class="form p-8" id="request_lead_creation" method="POST">
                                <!--begin::Shipping address-->
                                <div class="d-flex flex-column gap-5 gap-md-7" id="kt_ecommerce_edit_order_shipping_form">

                                    <input type="hidden" id="request_id" name="request_id" value="{{ $getRequestData->id }}">

                                    <!--begin::Input group-->
                                    <div class="fv-row">
                                        <!--begin::Label-->
                                        <label class="form-label" for="request_status">Request Status: </label>
                                        <!--end::Label-->

                                        <!--begin::Select2-->
                                        <select id="request_status" name="request_status" class="form-select" data-control="select2" data-placeholder="Select an option" tabindex="-1" aria-hidden="true">
                                            <option value="">--Select Option--</option>
                                            <option value="1">Approve</option>
                                            <option value="0">Reject</option>
                                        </select>
                                        <!--end::Select2-->
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group-->
                                    <div class="fv-row">
                                        <!--begin::Label-->
                                        <label class="form-label" for="remarks">Remarks: </label>
                                        <!--end::Label-->

                                        <!--begin::Select2-->
                                        <textarea id="remarks" name="remarks" class="form-control"></textarea>
                                        <!--end::Select2-->
                                    </div>
                                    <!--end::Input group-->

                                    <div class="d-flex justify-content-end mt-4">
                                        <!--begin::Button-->
                                        <button type="button" id="request_cancel" class="btn btn-light me-5">
                                            Cancel
                                        </button>
                                        <!--end::Button-->

                                        <!--begin::Button-->
                                        <button type="submit" id="request_submit" class="btn btn-primary">
                                            <span class="indicator-label">
                                                Save Changes
                                            </span>
                                            <span class="indicator-progress">
                                                Please wait... <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                            </span>
                                        </button>
                                        <!--end::Button-->
                                    </div>
                                </div>
                                <!--end::Shipping address-->
                            </form>
                        </div>
                        <!--end::Billing address-->
                    </div>
                    <!--end::Card body-->
                </div>
                @endif
                @endcan
                <!--end::Card-->
            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>
    <!--end::Content wrapper-->
@endsection

@section('custom_js')
    <script>
        let requestCreateLead = function () {
            let submitButton;
            let cancelButton;
            let validator;
            let form;

            // Init form inputs
            let initForm = function() {

                $(form.querySelector('[name="request_status"]')).on('change', function() {
                    validator.revalidateField('request_status');
                });
            }

            // Handle form validation and submittion
            var handleForm = function() {
                // Stepper custom navigation
                // Init form validation rules. For more info check the FormValidation plugin's official documentation:https://formvalidation.io/
                validator = FormValidation.formValidation(
                    form,
                    {
                        fields: {
                            request_status: {
                                validators: {
                                    notEmpty: {
                                        message: 'Select Request Status'
                                    }
                                }
                            },
                        },
                        plugins: {
                            trigger: new FormValidation.plugins.Trigger(),
                            bootstrap: new FormValidation.plugins.Bootstrap5({
                                rowSelector: '.fv-row',
                                eleInvalidClass: '',
                                eleValidClass: ''
                            })
                        }
                    }
                );

                // Action buttons
                submitButton.addEventListener('click', function (e) {
                    e.preventDefault();

                    // Validate form before submit
                    if (validator) {
                        validator.validate().then(function (status) {
                            console.log('validated!');
                            if (status == 'Valid')
                            {
                                let request_status = $('#request_status').val();
                                let request_id = $('#request_id').val();
                                let remarks = $('#remarks').val()
                                let request_status_text = $('#request_status').select2('data');
                                Swal.fire({
                                    text: "Are you sure you want to "+ request_status_text[0].text +" this request?",
                                    icon: "warning",
                                    showCancelButton: true,
                                    buttonsStyling: false,
                                    confirmButtonText: "Yes",
                                    cancelButtonText: "No, cancel",
                                    customClass: {
                                        confirmButton: "btn fw-bold btn-success",
                                        cancelButton: "btn fw-bold btn-active-light-primary"
                                    }
                                }).then(function (result) {
                                    if (result.value) {
                                        submitButton.setAttribute('data-kt-indicator', 'on');

                                        submitButton.disabled = true;

                                        axios.post('{{ route('change_status_create_lead') }}', {
                                            request_id: request_id,
                                            request_status: request_status,
                                            remarks: remarks,
                                        }, {
                                            headers: {
                                                'X-CSRF-TOKEN': '{{ @csrf_token() }}'
                                            }
                                        })
                                            .then(function (response) {
                                                submitButton.removeAttribute('data-kt-indicator');
                                                submitButton.disabled = false;
                                                let res = response.data;
                                                if (res.status) {
                                                    Swal.fire({
                                                        text: res.message,
                                                        icon: "success",
                                                        buttonsStyling: false,
                                                        confirmButtonText: "Ok",
                                                        customClass: {
                                                            confirmButton: "btn btn-primary"
                                                        }
                                                    });
                                                    form.reset();
                                                    window.location.reload();
                                                } else {
                                                    Swal.fire({
                                                        text: res.message,
                                                        icon: "error",
                                                        buttonsStyling: false,
                                                        confirmButtonText: "Ok",
                                                        customClass: {
                                                            confirmButton: "btn btn-primary"
                                                        }
                                                    });
                                                }
                                            })
                                            .catch(function (error) {
                                                console.log(error);
                                                submitButton.removeAttribute('data-kt-indicator');
                                                submitButton.disabled = false;
                                                Swal.fire({
                                                    text: "Error Occurred: " + error,
                                                    icon: "error",
                                                    buttonsStyling: false,
                                                    confirmButtonText: "Ok",
                                                    customClass: {
                                                        confirmButton: "btn btn-primary"
                                                    }
                                                });
                                            });
                                        //}, 2000);
                                    } else if (result.dismiss === 'cancel') {
                                        Swal.fire({
                                            text: "Transfer is cancelled",
                                            icon: "error",
                                            buttonsStyling: false,
                                            confirmButtonText: "Ok",
                                            customClass: {
                                                confirmButton: "btn fw-bold btn-primary",
                                            }
                                        });
                                        submitButton.removeAttribute('data-kt-indicator');
                                        submitButton.disabled = false;
                                    }
                                });
                            }
                            else
                            {
                                Swal.fire({
                                    text: "Sorry, looks like there are some errors detected, please try again.",
                                    icon: "error",
                                    buttonsStyling: false,
                                    confirmButtonText: "Ok, got it!",
                                    customClass: {
                                        confirmButton: "btn btn-primary"
                                    }
                                });
                            }
                        });
                    }
                });
            }

            return {
                // Public functions
                init: function () {
                    // Elements
                    form = document.querySelector('#request_lead_creation');
                    submitButton = document.getElementById('request_submit');
                    initForm();
                    handleForm();
                }
            };
        }();

        $(document).ready(function(){
            requestCreateLead.init();
        })
    </script>
@endsection
