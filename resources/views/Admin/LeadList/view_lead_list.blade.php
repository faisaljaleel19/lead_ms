@extends('Admin.Layouts.root')
@section('page_title', 'Dashboard')
@section('custom_css')
    <link href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.css" rel="stylesheet"/>
    <link href="{{ asset('assets/plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
    <style>
        .text-right
        {
            text-align: right;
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
                            <li class="breadcrumb-item text-gray-700">Lead List</li>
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
                                        <input type="text" data-kt-customer-table-filter="search" class="form-control form-control-solid w-250px ps-12" placeholder="Search Leads" />
                                    </div>
                                    <!--end::Search-->
                                </div>
                                <!--begin::Card title-->
                                <!--begin::Card toolbar-->
                                <div class="card-toolbar">
                                    <!--begin::Toolbar-->
                                    <div class="d-flex justify-content-end" data-kt-customer-table-toolbar="base">
                                        <button type="button" class="btn btn-secondary" name="refresh_btn">
                                            <i class="bi bi-arrow-clockwise fs-2 me-2"></i>Refresh
                                        </button>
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
                                <table class="table align-middle table-row-dashed fs-7 gy-5" id="kt_customers_table">
                                    <thead>
                                    <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                                        <th class="min-w-125px">Name</th>
                                        <th class="min-w-125px">Phone</th>
                                        <th class="min-w-125px">Campaign Name</th>
                                        <th class="min-w-125px">Activity Date</th>
                                        <th class="min-w-125px">Status</th>
                                        <th class="min-w-125px">Notes</th>
                                        <th class="min-w-125px">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody class="fw-semibold text-gray-600">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!--end::Col-->
                </div>
                <!--end::Row-->
                <!--begin::Modal - Customers - Add-->
                <div class="modal fade" id="kt_modal_add_customer" tabindex="-1" aria-hidden="true">
                    <!--begin::Modal dialog-->
                    <div class="modal-dialog modal-dialog-centered mw-650px">
                        <!--begin::Modal content-->
                        <div class="modal-content">
                            <!--begin::Form-->
                            <form class="form" action="#" id="kt_modal_add_customer_form" data-kt-redirect="../dist/apps/customers/list.html">
                                <!--begin::Modal header-->
                                <div class="modal-header" id="kt_modal_add_customer_header">
                                    <!--begin::Modal title-->
                                    <h2 class="fw-bold">Transfer Lead</h2>
                                    <!--end::Modal title-->
                                    <!--begin::Close-->
                                    <div id="kt_modal_add_customer_close" class="btn btn-icon btn-sm btn-active-icon-primary">
                                        <i class="ki-duotone ki-cross fs-1">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </div>
                                    <!--end::Close-->
                                </div>
                                <!--end::Modal header-->
                                <!--begin::Modal body-->
                                <div class="modal-body py-10 px-lg-17">
                                    <!--begin::Scroll-->
                                    <div class="scroll-y me-n7 pe-7" id="kt_modal_add_customer_scroll" data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto" data-kt-scroll-dependencies="#kt_modal_add_customer_header" data-kt-scroll-wrappers="#kt_modal_add_customer_scroll" data-kt-scroll-offset="300px">
                                        <input type="hidden" id="prospect_id" name="prospect_id"/>
                                        <!--begin::Input group-->
                                        <div class="fv-row mb-7">
                                            <!--begin::Label-->
                                            <label class="required fs-6 fw-semibold mb-2" for="name">Name</label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input type="text" class="form-control form-control-solid" placeholder="" name="name" id="name" readonly required/>
                                            <!--end::Input-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="fv-row mb-7">
                                            <!--begin::Label-->
                                            <label class="fs-6 fw-semibold mb-2" for="email">
                                                <span class="required">Phone No</span>
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input type="text" class="form-control form-control-solid" placeholder="" name="phone_no" id="phone_no" readonly required/>
                                            <!--end::Input-->
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                        <div class="d-flex flex-column mb-7 fv-row">
                                            <!--begin::Label-->
                                            <label class="fs-6 fw-semibold mb-2">
                                                <span class="required">Transfer To</span>
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <select name="lead_user" id="lead_user" aria-label="Select a User" data-placeholder="Select a User..." data-dropdown-parent="#kt_modal_add_customer" class="form-select form-select-solid fw-bold" required>

                                            </select>
                                            <!--end::Input-->
                                        </div>
                                        <!--end::Input group-->
                                    </div>
                                    <!--end::Scroll-->
                                </div>
                                <!--end::Modal body-->
                                <!--begin::Modal footer-->
                                <div class="modal-footer flex-center">
                                    <!--begin::Button-->
                                    <button type="reset" id="kt_modal_add_customer_cancel" class="btn btn-light me-3">Discard</button>
                                    <!--end::Button-->
                                    <!--begin::Button-->
                                    <button type="submit" id="kt_modal_add_customer_submit" class="btn btn-primary">
                                        <span class="indicator-label">Transfer Lead</span>
                                        <span class="indicator-progress">Please wait...
                                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                        </span>
                                    </button>
                                    <!--end::Button-->
                                </div>
                                <!--end::Modal footer-->
                            </form>
                            <!--end::Form-->
                        </div>
                    </div>
                </div>
                <!--end::Modal - Customers - Add-->
            </div>
            <!--end::Content container-->
        </div>
        <!--end::Content-->

    </div>
@endsection
@section('custom_js')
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
                    const realDate = moment(dateRow[4].innerHTML, "DD MMM YYYY, LT").format(); // select date from 5th column in table
                    dateRow[4].setAttribute('data-order', realDate);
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
                        "url": "{{ route('fetch_leads') }}",
                        "type": "POST",
                        "headers": {
                            'X-CSRF-TOKEN': '{{ @csrf_token() }}'
                        },
                        "data": {
                            "page_index": 1,
                            "page_size": 500,
                        }
                    },
                    'columns': [
                        {data: 'fullName', name: 'fullName'},
                        {data: 'Phone', name: 'Phone'},
                        {data: 'mx_Campaign_Name', name: 'mx_Campaign_Name'},
                        {data: 'ActivityDate', name: 'ActivityDate'},
                        {data: 'ProspectStage', name: 'ProspectStage'},
                        {data: 'notes', name: 'notes'},
                        {data: 'TransferAction', name: 'TransferAction'},
                    ]
                });

                // Re-init functions on every table re-draw -- more info: https://datatables.net/reference/event/draw
                datatable.on('draw', function () {
                    initToggleToolbar();
                    toggleToolbars();
                    KTMenu.init(); // reinit KTMenu instances
                });
            }

            let handleTransferLead = () => {
                $(table).dataTable().on('click', 'button', function(){
                    let prospect_id = $(this).data('prospect');
                    console.log(prospect_id);
                    axios.post('{{ route('get_lead_id') }}', { prospect_id: prospect_id }, {
                        headers: {
                            'X-CSRF-TOKEN': '{{ @csrf_token() }}'
                        }
                    }).then(function (response) {
                        $('#prospect_id').val(prospect_id);
                        $('#name').val(response.data[0].FirstName + ' ' + (response.data[0].LastName !== null ? response.data[0].LastName : ''));
                        $('#phone_no').val(response.data[0].Phone);
                    })
                    $('#kt_modal_add_customer').modal('show');
                })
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

                            axios.post('{{ route('delete_request_lead') }}', {id: selected_data,}, {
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
                    handleTransferLead();
                    refreshTable();
                }
            }
        }();

        var KTModalCustomersAdd = function () {
            var submitButton;
            var cancelButton;
            var closeButton;
            var validator;
            var form;
            var modal;


            // Init form inputs
            var handleForm = function () {
                // Init form validation rules. For more info check the FormValidation plugin's official documentation:https://formvalidation.io/
                validator = FormValidation.formValidation(
                    form,
                    {
                        fields: {
                            'name': {
                                validators: {
                                    notEmpty: {
                                        message: 'Name is required'
                                    }
                                }
                            },
                            'phone_no': {
                                validators: {
                                    notEmpty: {
                                        message: 'Phone No is required'
                                    }
                                }
                            },
                            'lead_user': {
                                validators: {
                                    notEmpty: {
                                        message: 'Transfer To User is Required'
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

                // Revalidate country field. For more info, plase visit the official plugin site: https://select2.org/
                $(form.querySelector('[name="name"]')).on('change', function() {
                    // Revalidate the field when an option is chosen
                    validator.revalidateField('name');
                });

                $(form.querySelector('[name="phone_no"]')).on('change', function() {
                    // Revalidate the field when an option is chosen
                    validator.revalidateField('phone_no');
                });

                $(form.querySelector('[name="lead_user"]')).on('change', function() {
                    // Revalidate the field when an option is chosen
                    validator.revalidateField('lead_user');
                });

                // Action buttons
                submitButton.addEventListener('click', function (e) {
                    e.preventDefault();

                    // Validate form before submit
                    if (validator) {
                        validator.validate().then(function (status) {
                            console.log('validated!');

                            if (status == 'Valid') {
                                submitButton.setAttribute('data-kt-indicator', 'on');

                                // Disable submit button whilst loading
                                submitButton.disabled = true;
                                let prospect_id = $('#prospect_id').val();
                                let lead_user = $('#lead_user').val();
                                console.log(prospect_id, lead_user);
                                {{--axios.post('{{ route('users_update') }}', {--}}
                                {{--    id: id,--}}
                                {{--    jobTitle: jobTitle,--}}
                                {{--    role: role,--}}
                                {{--    status: status,--}}
                                {{--}, {--}}
                                {{--    headers: {--}}
                                {{--        'X-CSRF-TOKEN': '{{ @csrf_token() }}'--}}
                                {{--    }--}}
                                {{--})--}}
                                {{--    .then(function (response) {--}}
                                {{--        submitButton.removeAttribute('data-kt-indicator');--}}
                                {{--        submitButton.disabled = false;--}}
                                {{--        let res = response.data;--}}
                                {{--        if (res.status) {--}}
                                {{--            Swal.fire({--}}
                                {{--                text: 'Lead Transferred Successfully',--}}
                                {{--                icon: "success",--}}
                                {{--                buttonsStyling: false,--}}
                                {{--                confirmButtonText: "Ok",--}}
                                {{--                customClass: {--}}
                                {{--                    confirmButton: "btn btn-primary"--}}
                                {{--                }--}}
                                {{--            });--}}
                                {{--            modal.hide();--}}
                                {{--            $('#name').val('');--}}
                                {{--            $('#phone_no').val('');--}}
                                {{--        } else {--}}
                                {{--            Swal.fire({--}}
                                {{--                text: 'Error Occurred while transferring lead to the user',--}}
                                {{--                icon: "error",--}}
                                {{--                buttonsStyling: false,--}}
                                {{--                confirmButtonText: "Ok",--}}
                                {{--                customClass: {--}}
                                {{--                    confirmButton: "btn btn-primary"--}}
                                {{--                }--}}
                                {{--            });--}}
                                {{--        }--}}
                                {{--    })--}}
                                {{--    .catch(function (error){--}}
                                {{--        Swal.fire({--}}
                                {{--            text: 'Error Occurred: ' + error,--}}
                                {{--            icon: "error",--}}
                                {{--            buttonsStyling: false,--}}
                                {{--            confirmButtonText: "Ok",--}}
                                {{--            customClass: {--}}
                                {{--                confirmButton: "btn btn-primary"--}}
                                {{--            }--}}
                                {{--        });--}}
                                {{--    })--}}
                            } else {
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

                cancelButton.addEventListener('click', function (e) {
                    e.preventDefault();

                    Swal.fire({
                        text: "Are you sure you would like to cancel?",
                        icon: "warning",
                        showCancelButton: true,
                        buttonsStyling: false,
                        confirmButtonText: "Yes, cancel it!",
                        cancelButtonText: "No, return",
                        customClass: {
                            confirmButton: "btn btn-primary",
                            cancelButton: "btn btn-active-light"
                        }
                    }).then(function (result) {
                        if (result.value) {
                            form.reset(); // Reset form
                            modal.hide(); // Hide modal
                        } else if (result.dismiss === 'cancel') {
                            Swal.fire({
                                text: "Your form has not been cancelled!.",
                                icon: "error",
                                buttonsStyling: false,
                                confirmButtonText: "Ok, got it!",
                                customClass: {
                                    confirmButton: "btn btn-primary",
                                }
                            });
                        }
                    });
                });

                closeButton.addEventListener('click', function(e){
                    e.preventDefault();

                    Swal.fire({
                        text: "Are you sure you would like to cancel?",
                        icon: "warning",
                        showCancelButton: true,
                        buttonsStyling: false,
                        confirmButtonText: "Yes, cancel it!",
                        cancelButtonText: "No, return",
                        customClass: {
                            confirmButton: "btn btn-primary",
                            cancelButton: "btn btn-active-light"
                        }
                    }).then(function (result) {
                        if (result.value) {
                            form.reset(); // Reset form
                            modal.hide(); // Hide modal
                        } else if (result.dismiss === 'cancel') {
                            Swal.fire({
                                text: "Your form has not been cancelled!.",
                                icon: "error",
                                buttonsStyling: false,
                                confirmButtonText: "Ok, got it!",
                                customClass: {
                                    confirmButton: "btn btn-primary",
                                }
                            });
                        }
                    });
                })
            }

            return {
                // Public functions
                init: function () {
                    // Elements
                    modal = new bootstrap.Modal(document.querySelector('#kt_modal_add_customer'));

                    form = document.querySelector('#kt_modal_add_customer_form');
                    submitButton = form.querySelector('#kt_modal_add_customer_submit');
                    cancelButton = form.querySelector('#kt_modal_add_customer_cancel');
                    closeButton = form.querySelector('#kt_modal_add_customer_close');

                    handleForm();
                }
            };
        }();

        function loadMSUsers()
        {
            axios.post('{{ route('fetch_users') }}', null, {
                headers: {
                    'X-CSRF-TOKEN': '{{ @csrf_token() }}'
                }
            }).then(function (response) {
                let result = [];
                for(let res in response.data)
                {
                    result.push({
                        id: response.data[res].mail,
                        text: response.data[res].displayName + ', ' + response.data[res].mail
                    });
                }
                $('#lead_user').select2({
                    data: result
                })
            })
        }

        // On document ready
        $(document).ready(function () {
            LeadRequestList.init();
            KTModalCustomersAdd.init();
            loadMSUsers();
        });

        function toggleTab(index)
        {
            $("#lead_request_tablist li:eq("+index+") a").tab("show");
        }
    </script>

@endsection
