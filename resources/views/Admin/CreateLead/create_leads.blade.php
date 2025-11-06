@extends('Admin.Layouts.root')
@section('page_title', 'Dashboard')
@section('custom_css')
    <link href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.css" rel="stylesheet"/>
    <link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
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
                            <li class="breadcrumb-item text-gray-700">Create Lead</li>
                            <!--end::Item-->
                        </ul>
                        <!--end::Breadcrumb-->
                        <!--begin::Title-->
                        {{--                        <h1 class="page-heading d-flex flex-column justify-content-center text-dark fw-bolder fs-1 lh-0">Request Lead</h1>--}}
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
                <div class="row gx-5 gx-xl-10 justify-content-center align-items-center">
                    <!--begin::Col-->
                    <div class="col-xxl-12 mb-5 mb-xl-10">
                        <ul class="nav nav-tabs nav-line-tabs mb-5 fs-6" id="lead_request_tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="tab" href="#request_lead">Create Lead</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#lead_request_list">Created Lead Lists</a>
                            </li>
                        </ul>
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="request_lead" role="tabpanel">
                                <!--begin::Chart widget 8-->
                                <div class="card card-flush h-xl-100">
                                    <form id="create_lead_form" class="form p-8" action="{{ route('create_lead_form') }}" method="POST">
                                        <!--begin::Heading-->
                                        <div class="mb-13 text-center">
                                            <!--begin::Title-->
                                            <h1 class="mb-3">Create Lead</h1>
                                            <!--end::Title-->
                                        </div>
                                        <!--end::Heading-->
                                        <!--begin::Input group-->
                                        <div class="d-flex flex-column mb-8 fv-row">
                                            <!--begin::Label-->
                                            <label class="d-flex fs-6 fw-semibold mb-2" for="reason_for_create">
                                                <span class="required">Reason for lead creation</span>
                                            </label>
                                            <!--end::Label-->
                                            <input type="text" class="form-control form-control-solid" placeholder="Reason for Lead Creation*" name="reason_for_create" id="reason_for_create"  required />
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="d-flex flex-column mb-8 fv-row">
                                            <!--begin::Label-->
                                            <label class="d-flex fs-6 fw-semibold mb-2" for="first_name">
                                                <span class="required">First Name</span>
                                            </label>
                                            <!--end::Label-->
                                            <input type="text" class="form-control form-control-solid" placeholder="First Name*" name="first_name" id="first_name"  required />
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                        <div class="d-flex flex-column mb-8 fv-row">
                                            <!--begin::Label-->
                                            <label class="d-flex fs-6 fw-semibold mb-2" for="last_name">
                                                <span class="required">Last Name</span>
                                            </label>
                                            <!--end::Label-->
                                            <input type="text" class="form-control form-control-solid" placeholder="Last Name*" name="last_name" id="last_name" required />
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                        <div class="d-flex flex-column mb-8 fv-row">
                                            <!--begin::Label-->
                                            <label class="d-flex fs-6 fw-semibold mb-2" for="email">
                                                <span class="required">Email</span>
                                            </label>
                                            <!--end::Label-->
                                            <input type="email" class="form-control form-control-solid" placeholder="Email*" name="email" id="email" required />
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                        <div class="d-flex flex-column mb-8 fv-row">
                                            <!--begin::Label-->
                                            <label class="d-flex fs-6 fw-semibold mb-2" for="phone">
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
                                        <!--end::Input group-->



                                        <!--begin::Input group-->
                                        <div class="d-flex flex-column mb-8 fv-row">
                                            <label class="required fs-6 fw-semibold mb-2" for="lead_category">Lead Category</label>
                                            <select class="form-select form-select-solid" data-control="select2" data-hide-search="true" data-placeholder="Select" name="lead_category" id="lead_category" required>
                                                <option value="">Select...</option>
                                                <option value="">--Select--</option>
                                                <option value="Reference">Reference</option>
                                                <option value="Sibling">Sibling</option>
                                                <option value="Inbound">Inbound</option>
                                            </select>
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Actions-->
                                        <div class="text-center">
                                            <button type="reset" id="request_cancel" class="btn btn-light me-3">Cancel</button>
                                            <button type="submit" id="request_submit" class="btn btn-primary">
                                                <span class="indicator-label">Create Lead</span>
                                                <span class="indicator-progress">Please wait...
                                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                                </span>
                                            </button>
                                        </div>
                                        <!--end::Actions-->
                                    </form>
                                </div>
                                <!--end::Chart widget 8-->
                            </div>
                            <div class="tab-pane fade" id="lead_request_list" role="tabpanel">
                                <div class="card card-flush h-xl-100">
                                    <!--begin::Card header-->
                                    <div class="card-header border-0 pt-6">
                                        <!--begin::Card title-->
                                        <div class="card-title">
                                            <!--begin::Search-->
                                            <div class="d-flex align-items-center position-relative my-1">
                                                <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-5">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                </i>
                                                <input type="text" data-kt-customer-table-filter="search" class="form-control form-control-solid w-250px ps-12" placeholder="Search Requests" />
                                            </div>
                                            <!--end::Search-->
                                        </div>
                                        <!--begin::Card title-->
                                        <!--begin::Card toolbar-->
                                        <div class="card-toolbar">
                                            <!--begin::Toolbar-->
                                            <div class="d-flex justify-content-end" data-kt-customer-table-toolbar="base">
                                                <!--begin::Add customer-->
                                                <button type="button" class="btn btn-primary me-3" data-bs-toggle="tabs" onclick="toggleTab(0)">
                                                    <i class="ki-duotone ki-plus-circle">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                    Create Lead
                                                </button>
                                                <button type="button" class="btn btn-secondary" name="refresh_btn">
                                                    <i class="ki-duotone ki-arrows-circle">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                    Refresh
                                                </button>
                                                <!--end::Add customer-->
                                            </div>
                                            <!--end::Toolbar-->
                                            <!--begin::Group actions-->
                                            <div class="d-flex justify-content-end align-items-center d-none" data-kt-customer-table-toolbar="selected">
                                                <div class="fw-bold me-5">
                                                    <span class="me-2" data-kt-customer-table-select="selected_count"></span>Selected</div>
                                                <button type="button" class="btn btn-danger" data-kt-customer-table-select="delete_selected">Delete Selected</button>
                                            </div>
                                            <!--end::Group actions-->
                                        </div>
                                        <!--end::Card toolbar-->
                                    </div>
                                    <!--end::Card header-->
                                    <div class="card-body pt-0">
                                        <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_customers_table">
                                            <thead>
                                            <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                                                <th class="w-10px pe-2">
                                                    <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                                                        <input class="form-check-input" type="checkbox" data-kt-check="true" data-kt-check-target="#kt_customers_table .form-check-input" value="1" />
                                                    </div>
                                                </th>
                                                <th class="min-w-125px">First Name</th>
                                                <th class="min-w-125px">Last Name</th>
                                                <th class="min-w-125px">Country</th>
                                                <th class="min-w-125px">Status</th>
                                                <th class="min-w-125px">Requested By</th>
                                                <th class="text-end min-w-70px">Actions</th>
                                            </tr>
                                            </thead>
                                            <tbody class="fw-semibold text-gray-600">
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                    <!--end::Col-->
                </div>
                <!--end::Row-->
            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->

    </div>
@endsection
@section('custom_js')
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js"></script>
    <script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 5000,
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
            let iti;

            // Init form inputs
            var initForm = function() {
                const input = document.querySelector("#phone");
                iti = window.intlTelInput(input, {
                    preferredCountries: ['ae', 'sa', 'in', 'bh'],
                    utilsScript: 'https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js',
                    hiddenInput: 'full_phone',
                });

                $(form.querySelector('[name="reason_for_create"]')).on('change', function() {
                    validator.revalidateField('reason_for_create');
                });

                $(form.querySelector('[name="first_name"]')).on('change', function() {
                    validator.revalidateField('first_name');
                });

                $(form.querySelector('[name="last_name"]')).on('change', function() {
                    validator.revalidateField('last_name');
                });

                $(form.querySelector('[name="email"]')).on('change', function() {
                    validator.revalidateField('email');
                });

                $(form.querySelector('[name="phone"]')).on('change', function() {
                    // Revalidate the field when an option is chosen
                    if(!iti.isValidNumber())
                    {
                        validator.updateFieldStatus('phone', 'Invalid', 'checkPhoneNo');
                    }
                    validator.revalidateField('phone');
                });

                $(form.querySelector('[name="lead_category"]')).on('change', function() {
                    validator.revalidateField('lead_category');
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
                            reason_for_create: {
                                validators: {
                                    notEmpty: {
                                        message: 'Reason for creation is required'
                                    }
                                }
                            },
                            first_name: {
                                validators: {
                                    notEmpty: {
                                        message: 'First Name is required'
                                    }
                                }
                            },
                            last_name: {
                                validators: {
                                    notEmpty: {
                                        message: 'Last Name is required'
                                    }
                                }
                            },
                            email: {
                                validators: {
                                    notEmpty: {
                                        message: 'Email is required'
                                    },
                                    emailAddress: {
                                        message: 'Email ID is invalid',
                                    },
                                }
                            },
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
                            lead_category: {
                                validators: {
                                    notEmpty: {
                                        message: 'Select Lead Category'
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
                                Swal.fire({
                                    text: "Are you sure you want to create this " + iti.getNumber() + " lead create request?",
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

                                        let reason_for_create = $('#reason_for_create').val();
                                        let first_name = $('#first_name').val();
                                        let last_name = $('#last_name').val();
                                        let email = $('#email').val();
                                        let country_data = iti.getSelectedCountryData();
                                        let country_name = country_data.name;
                                        let country = country_name.split("(");
                                        let country_code = country_data.iso2.toUpperCase();
                                        let phone_code = iti.getSelectedCountryData().dialCode;
                                        let phone_no = iti.getNumber().replace('+' + phone_code, '');
                                        let full_no = '+' + phone_code + '-' + phone_no;
                                        let lead_category = $('#lead_category').val();

                                        console.log(phone_no);
                                        axios.post('{{ route('create_lead_form') }}', {
                                            reason_for_create: reason_for_create,
                                            first_name: first_name,
                                            last_name: last_name,
                                            email: email,
                                            country: country[0],
                                            phone_no: full_no,
                                            lead_category: lead_category,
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
                    form = document.querySelector('#create_lead_form');
                    submitButton = document.getElementById('request_submit');
                    initForm();
                    handleForm();
                }
            };
        }();

        let LeadRequestList = function () {
            // Define shared variables
            let datatable;
            let filterMonth;
            let filterPayment;
            let table;

            // Private functions
            let initCustomerList = function () {
                // Set date data order
                const tableRows = table.querySelectorAll('tbody tr');

                tableRows.forEach(row => {
                    const dateRow = row.querySelectorAll('td');
                    const realDate = moment(dateRow[5].innerHTML, "DD MMM YYYY, LT").format(); // select date from 5th column in table
                    dateRow[5].setAttribute('data-order', realDate);
                });

                // Init datatable --- more info on datatables: https://datatables.net/manual/
                datatable = $(table).DataTable({
                    "info": false,
                    'order': [],
                    'columnDefs': [
                        { orderable: false, targets: 0 }, // Disable ordering on column 0 (checkbox)
                        { orderable: false, targets: 5 }, // Disable ordering on column 6 (actions)
                    ],
                    "ajax": {
                        "url": "{{ route('create_lead_list') }}",
                        "type": "GET",
                    },
                    'columns': [
                        @can('create_lead_request_delete')
                        {data: 'selection', name: 'selection'},
                        @endcan
                        {data: 'first_name', name: 'first_name'},
                        {data: 'last_name', name: 'last_name'},
                        {data: 'country', name: 'country'},
                        {data: 'request_status', name: 'request_status'},
                        {data: 'requested_by', name: 'requested_by'},
                        {data: 'action', name: 'action'},
                    ]
                });

                // Re-init functions on every table re-draw -- more info: https://datatables.net/reference/event/draw
                datatable.on('draw', function () {
                    initToggleToolbar();
                    handleDeleteRows();
                    toggleToolbars();
                    KTMenu.init(); // reinit KTMenu instances
                });
            }

            let refreshTable = () => {
                const refreshBtn = document.querySelector('[name="refresh_btn"]');
                refreshBtn.addEventListener('click', function() {
                    // Populate the page loading element dynamically.
                    // Optionally you can skipt this part and place the HTML
                    // code in the body element by refer to the above HTML code tab.
                    const loadingEl = document.createElement("div");
                    document.body.prepend(loadingEl);
                    loadingEl.classList.add("page-loader");
                    loadingEl.classList.add("flex-column");
                    loadingEl.classList.add("bg-dark");
                    loadingEl.classList.add("bg-opacity-25");
                    loadingEl.innerHTML = `
                        <span class="spinner-border text-primary" role="status"></span>
                        <span class="text-gray-800 fs-6 fw-semibold mt-5">Loading...</span>
                    `;

                    // Show page loading
                    KTApp.showPageLoading();
                    datatable.ajax.reload();
                    // Hide after 3 seconds
                    setTimeout(function() {
                        KTApp.hidePageLoading();
                        loadingEl.remove();
                    }, 2000);
                });
            }

            // Search Datatable --- official docs reference: https://datatables.net/reference/api/search()
            let handleSearchDatatable = () => {
                const filterSearch = document.querySelector('[data-kt-customer-table-filter="search"]');
                filterSearch.addEventListener('keyup', function (e) {
                    datatable.search(e.target.value).draw();
                });
            }

            // Filter Datatable
            let handleFilterDatatable = () => {
                // Select filter options
                filterMonth = $('[data-kt-customer-table-filter="month"]');
                filterPayment = document.querySelectorAll('[data-kt-customer-table-filter="payment_type"] [name="payment_type"]');
                const filterButton = document.querySelector('[data-kt-customer-table-filter="filter"]');

                // Filter datatable on submit
                filterButton.addEventListener('click', function () {
                    // Get filter values
                    const monthValue = filterMonth.val();
                    let paymentValue = '';

                    // Get payment value
                    filterPayment.forEach(r => {
                        if (r.checked) {
                            paymentValue = r.value;
                        }

                        // Reset payment value if "All" is selected
                        if (paymentValue === 'all') {
                            paymentValue = '';
                        }
                    });

                    // Build filter string from filter options
                    const filterString = monthValue + ' ' + paymentValue;

                    // Filter datatable --- official docs reference: https://datatables.net/reference/api/search()
                    datatable.search(filterString).draw();
                });
            }

            // Delete customer
            var handleDeleteRows = () => {
                // Select all delete buttons
                const deleteButtons = table.querySelectorAll('[data-kt-customer-table-filter="delete_row"]');

                deleteButtons.forEach(d => {
                    // Delete button on click
                    d.addEventListener('click', function (e) {
                        e.preventDefault();

                        // Select parent row
                        const parent = e.target.closest('tr');

                        // Get customer name
                        const customerName = parent.querySelectorAll('td')[1].innerText;

                        // SweetAlert2 pop up --- official docs reference: https://sweetalert2.github.io/
                        Swal.fire({
                            text: "Are you sure you want to delete " + customerName + "?",
                            icon: "warning",
                            showCancelButton: true,
                            buttonsStyling: false,
                            confirmButtonText: "Yes, delete!",
                            cancelButtonText: "No, cancel",
                            customClass: {
                                confirmButton: "btn fw-bold btn-danger",
                                cancelButton: "btn fw-bold btn-active-light-primary"
                            }
                        }).then(function (result) {
                            if (result.value) {
                                Swal.fire({
                                    text: "You have deleted " + customerName + "!.",
                                    icon: "success",
                                    buttonsStyling: false,
                                    confirmButtonText: "Ok, got it!",
                                    customClass: {
                                        confirmButton: "btn fw-bold btn-primary",
                                    }
                                }).then(function () {
                                    // Remove current row
                                    datatable.row($(parent)).remove().draw();
                                });
                            } else if (result.dismiss === 'cancel') {
                                Swal.fire({
                                    text: customerName + " was not deleted.",
                                    icon: "error",
                                    buttonsStyling: false,
                                    confirmButtonText: "Ok, got it!",
                                    customClass: {
                                        confirmButton: "btn fw-bold btn-primary",
                                    }
                                });
                            }
                        });
                    })
                });
            }

            // Reset Filter
            // var handleResetForm = () => {
            //     // Select reset button
            //     const resetButton = document.querySelector('[data-kt-customer-table-filter="reset"]');
            //
            //     // Reset datatable
            //     resetButton.addEventListener('click', function () {
            //         // Reset month
            //         filterMonth.val(null).trigger('change');
            //
            //         // Reset payment type
            //         filterPayment[0].checked = true;
            //
            //         // Reset datatable --- official docs reference: https://datatables.net/reference/api/search()
            //         datatable.search('').draw();
            //     });
            // }

            // Init toggle toolbar
            var initToggleToolbar = () => {
                // Toggle selected action toolbar
                // Select all checkboxes
                const checkboxes = table.querySelectorAll('[type="checkbox"]');

                // Select elements
                const deleteSelected = document.querySelector('[data-kt-customer-table-select="delete_selected"]');

                // Toggle delete selected toolbar
                checkboxes.forEach(c => {
                    // Checkbox on click event
                    c.addEventListener('click', function () {
                        setTimeout(function () {
                            toggleToolbars();
                        }, 50);
                    });
                });

                // Deleted selected rows
                deleteSelected.addEventListener('click', function () {
                    // SweetAlert2 pop up --- official docs reference: https://sweetalert2.github.io/
                    Swal.fire({
                        text: "Are you sure you want to delete selected requests?",
                        icon: "warning",
                        showCancelButton: true,
                        buttonsStyling: false,
                        confirmButtonText: "Yes, delete!",
                        cancelButtonText: "No, cancel",
                        customClass: {
                            confirmButton: "btn fw-bold btn-danger",
                            cancelButton: "btn fw-bold btn-active-light-primary"
                        }
                    }).then(function (result) {
                        if (result.value) {
                            let selected_data = [];
                            let i = 0;
                            checkboxes.forEach(c => {
                                if (c.checked) {
                                    console.log(c.getAttribute('data-request-id'));
                                    selected_data[i] = c.getAttribute('data-request-id');
                                    // datatable.row($(c.closest('tbody tr'))).remove().draw();
                                    i++;
                                }
                            });

                            axios.post('{{ route('delete_create_lead_request') }}', {id: selected_data,}, {
                                headers: {
                                    'X-CSRF-TOKEN': '{{ @csrf_token() }}'
                                }
                            }).then(function (response) {
                                console.log(response);
                                if(response.data.deleted_count) {
                                    Swal.fire({
                                        text: "From selected "+ response.data.total + ", " + response.data.deleted_count + " is deleted.",
                                        icon: "success",
                                        buttonsStyling: false,
                                        confirmButtonText: "Ok, got it!",
                                        customClass: {
                                            confirmButton: "btn fw-bold btn-primary",
                                        }
                                    }).then(function () {
                                        datatable.ajax.reload();
                                    });
                                }
                            })


                            // Remove header checked box
                            const headerCheckbox = table.querySelectorAll('[type="checkbox"]')[0];
                            headerCheckbox.checked = false;

                        } else if (result.dismiss === 'cancel') {
                            Swal.fire({
                                text: "Selected requests was not deleted.",
                                icon: "error",
                                buttonsStyling: false,
                                confirmButtonText: "Ok, got it!",
                                customClass: {
                                    confirmButton: "btn fw-bold btn-primary",
                                }
                            });
                        }
                    });
                });
            }

            // Toggle toolbars
            const toggleToolbars = () => {
                // Define variables
                const toolbarBase = document.querySelector('[data-kt-customer-table-toolbar="base"]');
                const toolbarSelected = document.querySelector('[data-kt-customer-table-toolbar="selected"]');
                const selectedCount = document.querySelector('[data-kt-customer-table-select="selected_count"]');

                // Select refreshed checkbox DOM elements
                const allCheckboxes = table.querySelectorAll('tbody [type="checkbox"]');

                // Detect checkboxes state & count
                let checkedState = false;
                let count = 0;

                // Count checked boxes
                allCheckboxes.forEach(c => {
                    if (c.checked) {
                        checkedState = true;
                        count++;
                    }
                });

                // Toggle toolbars
                if (checkedState) {
                    selectedCount.innerHTML = count;
                    toolbarBase.classList.add('d-none');
                    toolbarSelected.classList.remove('d-none');
                } else {
                    toolbarBase.classList.remove('d-none');
                    toolbarSelected.classList.add('d-none');
                }
            }

            // Public methods
            return {
                init: function () {
                    table = document.querySelector('#kt_customers_table');

                    if (!table) {
                        return;
                    }

                    initCustomerList();
                    initToggleToolbar();
                    handleSearchDatatable();
                    //handleFilterDatatable();
                    handleDeleteRows();
                    //handleResetForm();
                    refreshTable();
                }
            }
        }();

        // On document ready
        $(document).ready(function () {
            checkLead.init();
            LeadRequestList.init();
        });

        function toggleTab(index)
        {
            $("#lead_request_tablist li:eq("+index+") a").tab("show");
        }
    </script>

@endsection
