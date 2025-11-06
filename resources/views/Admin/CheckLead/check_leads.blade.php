@extends('Admin.Layouts.root')
@section('page_title', 'Dashboard')
@section('custom_css')
    <link href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.css" rel="stylesheet"/>
    <style>
        .fv-plugins-message-container
        {
            text-align: center;
        }
    </style>
@endsection
@section('main_content')
    <div class="d-flex flex-column flex-column-fluid">
        <!--begin::Toolbar-->
        <div id="kt_app_toolbar" class="app-toolbar pt-5">
            <!--begin::Toolbar container-->
            <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex align-items-stretch">
                <!--begin::Toolbar wrapper-->
                <div class="app-toolbar-wrapper d-flex flex-stack flex-wrap gap-4 w-100">
                    <!--begin::Page title-->
                    <div class="page-title d-flex flex-column gap-1 me-3 mb-2">
                        <!--begin::Breadcrumb-->
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold mb-6">
                            <li class="breadcrumb-item text-gray-700 fw-bold lh-1">Leads</li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="breadcrumb-item">
                                <i class="ki-duotone ki-right fs-4 text-gray-700 mx-n1"></i>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="breadcrumb-item text-gray-700">Check Lead</li>
                            <!--end::Item-->
                        </ul>
                        <!--end::Breadcrumb-->
                        <!--begin::Title-->
                        <h1 class="page-heading d-flex flex-column justify-content-center text-dark fw-bolder fs-1 lh-0">Check Lead</h1>
                        <!--end::Title-->
                    </div>
                    <!--end::Page title-->
                    <!--begin::Actions-->
{{--                    <a href="#" class="btn btn-sm btn-success ms-3 px-4 py-3" data-bs-toggle="modal" data-bs-target="#kt_modal_create_app">Create Project</a>--}}
                    <!--end::Actions-->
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
                <!--begin::Row-->
                <div class="row gx-5 gx-xl-10">
                    <!--begin::Col-->
                    <div class="col-xxl-12 mb-5 mb-xl-10">
                        <!--begin::Chart widget 8-->
                        <div class="card card-flush h-xl-100">
                            <form id="search_lead_form" class="form p-8" action="{{ route('search_lead') }}" method="POST">
                                @csrf
                                <!--begin::Heading-->
                                <div class="mb-13 text-center">
                                    <!--begin::Title-->
                                    <h1 class="mb-3">Check Lead</h1>
                                    <!--end::Title-->
                                </div>
                                <!--end::Heading-->
                                <!--begin::Input group-->
                                <div class="d-flex flex-column mb-8 align-items-center fv-row">
                                    <!--begin::Label-->
                                    <label class="d-flex align-items-center fs-6 fw-semibold mb-2" for="phone">
                                        <span class="required">Mobile No.</span>
                                        <span class="ms-2" data-bs-toggle="tooltip" title="Enter Mobile Number Correctly">
																	<i class="ki-duotone ki-information fs-7">
																		<span class="path1"></span>
																		<span class="path2"></span>
																		<span class="path3"></span>
																	</i>
																</span>
                                    </label>
                                    <!--end::Label-->
                                    <input type="text" class="form-control form-control-solid" placeholder="Mobile No." name="phone" id="phone" required/>
                                </div>
                                <!--begin::Actions-->
                                <div class="text-center">
                                    <button type="reset" id="check_lead_cancel" class="btn btn-light me-3">Cancel</button>
                                    <button type="submit" id="check_lead_submit" class="btn btn-primary">
                                        <span class="indicator-label">Search</span>
                                        <span class="indicator-progress">Please wait...
																<span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                    </button>
                                </div>
                                <!--end::Actions-->
                            </form>
                        </div>
                        <!--end::Chart widget 8-->
                    </div>
                    <!--end::Col-->
                </div>
                <!--begin::Content-->
                <div id="lead_section" class="app-content flex-column-fluid">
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
                                                <div class="fw-bold fs-3 text-gray-800 mb-8" id="lead_id"></div>
                                                <!--end::Label-->
                                                <!--begin::Row-->
                                                <div class="row g-5 mb-11">
                                                    <!--end::Col-->
                                                    <div class="col-sm-6">
                                                        <!--end::Label-->
                                                        <div class="fw-semibold fs-7 text-gray-600 mb-1">Full Name:</div>
                                                        <!--end::Label-->
                                                        <!--end::Col-->
                                                        <div class="fw-bold fs-6 text-gray-800" id="full_name"></div>
                                                        <!--end::Col-->
                                                    </div>
                                                    <!--end::Col-->
                                                    <!--end::Col-->
                                                    <div class="col-sm-6">
                                                        <!--end::Label-->
                                                        <div class="fw-semibold fs-7 text-gray-600 mb-1">Contact No.:</div>
                                                        <!--end::Label-->
                                                        <!--end::Info-->
                                                        <div class="fw-bold fs-6 text-gray-800 d-flex align-items-center flex-wrap">
                                                            <span class="pe-2" id="contact_phone"></span>
                                                        </div>
                                                        <!--end::Info-->
                                                    </div>
                                                    <!--end::Col-->
                                                </div>
                                                <!--end::Row-->
                                                <!--begin::Row-->
                                                <div class="row g-5 mb-12">
                                                    <!--end::Col-->
                                                    <div class="col-sm-6">
                                                        <!--end::Label-->
                                                        <div class="fw-semibold fs-7 text-gray-600 mb-1">Email:</div>
                                                        <!--end::Label-->
                                                        <!--end::Text-->
                                                        <div class="fw-bold fs-6 text-gray-800" id="email_id"></div>
                                                        <!--end::Text-->
                                                    </div>
                                                    <!--end::Col-->
                                                    <!--end::Col-->
                                                    <div class="col-sm-6">
                                                        <!--end::Label-->
                                                        <div class="fw-semibold fs-7 text-gray-600 mb-1">Country:</div>
                                                        <!--end::Label-->
                                                        <!--end::Text-->
                                                        <div class="fw-bold fs-6 text-gray-800" id="country"></div>
                                                        <!--end::Text-->
                                                    </div>
                                                    <!--end::Col-->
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
                                            <div class="mb-8">
                                                <div class="fw-semibold text-gray-600 fs-7">Lead Stage:</div>
                                                <span id="status"></span>
                                                {{--                                        <span class="badge badge-light-warning">Pending Payment</span>--}}
                                            </div>
                                            <!--end::Labels-->
                                            <!--begin::Item-->
                                            <div class="mb-6">
                                                <div class="fw-semibold text-gray-600 fs-7">Owner Name:</div>
                                                <div class="fw-bold text-gray-800 fs-6" id="owner_name"></div>
                                            </div>
                                            <!--end::Item-->
                                            <!--begin::Item-->
                                            <div class="mb-6">
                                                <div class="fw-semibold text-gray-600 fs-7">Owner ID:</div>
                                                <div class="fw-bold text-gray-800 fs-6" id="owner_id"></div>
                                            </div>
                                            <!--end::Item-->
                                            <!--begin::Item-->
                                            <div class="mb-6">
                                                <div class="fw-semibold text-gray-600 fs-7">Owner Email Address:</div>
                                                <div class="fw-bold text-gray-800 fs-6" id="owner_email"></div>
                                            </div>
                                            <!--end::Item-->
                                        </div>
                                        <!--end::Invoice 2 sidebar-->
                                    </div>
                                    <!--end::Sidebar-->
                                </div>
                                <!--end::Layout-->
                            </div>
                            <!--end::Body-->
                        </div>
                        <!--end::Invoice 2 main-->
                    </div>
                    <!--end::Content container-->
                </div>
                <!--end::Content-->
            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->
    </div>
@endsection
@section('custom_js')
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js"></script>
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });
        var checkLead = function () {
            var submitButton;
            var cancelButton;
            var validator;
            var form;
            var modal;
            var modalEl;
            let iti;

                // Init form inputs
            var initForm = function() {
                const input = document.querySelector("#phone");
                let options;
                @role('gr_user')
                    options = {
                        preferredCountries: ['ms', 'ae', 'sa', 'in', 'bh'],
                        utilsScript: 'https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js',
                        hiddenInput: 'full_phone',
                    };
                @else
                    options = {
                        preferredCountries: ['ae', 'sa', 'in', 'bh'],
                        utilsScript: 'https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js',
                        hiddenInput: 'full_phone',
                    };
                @endrole
                iti = window.intlTelInput(input, options);
                // Due date. For more info, please visit the official plugin site: https://flatpickr.js.org/

                // Ticket user. For more info, plase visit the official plugin site: https://select2.org/
                $(form.querySelector('[name="phone"]')).on('change', function() {
                    // Revalidate the field when an option is chosen
                    validator.revalidateField('phone');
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
                            phone: {
                                validators: {
                                    notEmpty: {
                                        message: 'Mobile No. is required'
                                    },
                                    callback:  {
                                        message: 'Mobile No. is invalid',
                                        callback: function (input) {
                                            if(input !== '') {
                                                return !!iti.isValidNumber();
                                            }
                                        },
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

                            if (status == 'Valid') {
                                submitButton.setAttribute('data-kt-indicator', 'on');

                                // Disable button to avoid multiple click
                                submitButton.disabled = true;

                                // setTimeout(function() {
                                    //submitButton.removeAttribute('data-kt-indicator');

                                    // Enable button
                                    //submitButton.disabled = false;

                                    //form.submit(); // Submit form
                                let phone_code = iti.getSelectedCountryData().dialCode;
                                let phone_no = iti.getNumber().replace('+' + phone_code, '');
                                let full_no = '+' + phone_code + '-' + phone_no;
                                console.log(phone_no);
                                axios.post('{{ route('search_lead') }}', {
                                    full_phone: full_no
                                },{
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ @csrf_token() }}'
                                    }
                                })
                                    .then(function (response) {
                                        if(response.data.Name != undefined)
                                        {
                                            Toast.fire({
                                                icon: "success",
                                                title: "Lead Found"
                                            });
                                            submitButton.removeAttribute('data-kt-indicator');
                                            submitButton.disabled = false;
                                            let res = response.data;
                                            if(res.Name) {
                                                $('#full_name').html(res.Name);
                                                $('#contact_phone').html(res.Phone);
                                                $('#email_id').html(res.Email);
                                                let country = res.Country != null ? res.Country : 'N/A';
                                                $('#country').html(country);
                                                $('#owner_id').html(res.OwnerId);
                                                $('#owner_name').html(res.OwnerIdName);
                                                $('#owner_email').html(res.OwnerIdEmailAddress);
                                                if (res.Design == 'success') {
                                                    $('#status').addClass('badge badge-light-success me-2').html(res.Status);
                                                } else if (res.Design == 'danger') {
                                                    $('#status').addClass('badge badge-light-danger me-2').html(res.Status);
                                                } else {
                                                    $('#status').addClass('badge badge-light-warning me-2').html(res.Status);
                                                }
                                                $('#lead_section').show();
                                            }
                                        }
                                        else
                                        {
                                            Toast.fire({
                                                icon: "error",
                                                title: "Lead Not Found"
                                            });
                                            submitButton.removeAttribute('data-kt-indicator');
                                            submitButton.disabled = false;
                                        }
                                    })
                                    .catch(function (error) {
                                        console.log(error);
                                        submitButton.removeAttribute('data-kt-indicator');
                                        submitButton.disabled = false;
                                        Toast.fire({
                                            icon: "error",
                                            title: "Error Occurred while checking Lead"
                                        });
                                    });
                                //}, 2000);
                            } else {
                                // Show error message.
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
                    $('#lead_section').hide();
                    form = document.querySelector('#search_lead_form');
                    submitButton = document.getElementById('check_lead_submit');
                    initForm();
                    handleForm();
                }
            };
        }();

        // On document ready
        $(document).ready(function () {
            checkLead.init();
        });
    </script>

@endsection
