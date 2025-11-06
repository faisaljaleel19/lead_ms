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
                            <li class="breadcrumb-item text-gray-700 fw-bold lh-1">Notes</li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="breadcrumb-item">
                                <i class="ki-duotone ki-right fs-4 text-gray-700 mx-n1"></i>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="breadcrumb-item text-gray-700">{{ $prospect_id }}</li>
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
                        <ul class="nav nav-tabs nav-pills border-0 mb-5 fs-6" id="lead_request_tablist">
                            {{--                            <li class="nav-item">--}}
                            {{--                                <a class="nav-link btn btn-flex btn-light-primary active" data-bs-toggle="tab" href="#request_lead"><i class="bi bi-plus-circle fs-2 me-2"></i>Request Lead</a>--}}
                            {{--                            </li>--}}
                            <li class="nav-item">
                                <a class="nav-link btn btn-flex btn-light-primary" data-bs-toggle="tab" href="#lead_request_list"><i class="bi bi-card-list fs-2 me-2"></i>Note List</a>
                            </li>
                        </ul>
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="lead_request_list" role="tabpanel">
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
                                        <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_customers_table">
                                            <thead>
                                            <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                                                <th class="min-w-125px">Notes</th>
                                                <th class="min-w-125px">Created by</th>
                                                <th class="min-w-125px">Created On</th>
                                                <th class="min-w-125px">Attachment</th>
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


                // Init datatable --- more info on datatables: https://datatables.net/manual/
                datatable = $(table).DataTable({
                    "info": false,
                    'order': [],
                    "ajax": {
                        "url": "{{ route('fetch_notes') }}",
                        "type": "POST",
                        "headers": {
                            'X-CSRF-TOKEN': '{{ @csrf_token() }}'
                        },
                        "data": {
                            "prospect_id": '{{ $prospect_id }}'
                        }
                    },
                    'columns': [
                        {data: 'Note', name: 'Note'},
                        {data: 'CreatedByName', name: 'CreatedByName'},
                        {data: 'CreatedOn', name: 'CreatedOn'},
                        {data: 'AttachmentURL', name: 'AttachmentURL'},
                    ]
                });

                // Re-init functions on every table re-draw -- more info: https://datatables.net/reference/event/draw
                datatable.on('draw', function () {
                    initToggleToolbar();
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
                    refreshTable();
                }
            }
        }();

        // On document ready
        $(document).ready(function () {
            LeadRequestList.init();
        });

        function toggleTab(index)
        {
            $("#lead_request_tablist li:eq("+index+") a").tab("show");
        }
    </script>

@endsection
