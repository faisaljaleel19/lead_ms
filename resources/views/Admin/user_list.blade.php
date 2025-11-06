@extends('Admin.Layouts.root')
@section('page_title', 'User List')
@section('custom_css')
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
                            <li class="breadcrumb-item text-gray-700 fw-bold lh-1">Users</li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="breadcrumb-item">
                                <i class="ki-duotone ki-right fs-4 text-gray-700 mx-n1"></i>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="breadcrumb-item text-gray-700">User List</li>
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
                                            <i class="ki-duotone ki-arrows-circle">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                            Refresh
                                        </button>
                                    </div>
                                    <!--end::Toolbar-->
                                </div>
                                <!--end::Card toolbar-->
                            </div>
                            <!--end::Card header-->
                            <div class="card-body pt-0">
                                <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_customers_table">
                                    <thead>
                                    <tr class="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                                        <th class="min-w-125px">User</th>
                                        <th class="min-w-125px">Job Title</th>
                                        <th class="min-w-125px">Role</th>
                                        <th class="min-w-125px">Status</th>
                                        <th class="min-w-125px">Last Login</th>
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
                                    <h2 class="fw-bold">Edit User</h2>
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
                                        <input type="hidden" id="user_id" name="user_id"/>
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
                                                <span class="required">Email</span>
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input type="email" class="form-control form-control-solid" placeholder="" name="email" id="email" readonly required/>
                                            <!--end::Input-->
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="fv-row mb-15">
                                            <!--begin::Label-->
                                            <label class="required fs-6 fw-semibold mb-2" for="job_title">Job Title</label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input type="text" class="form-control form-control-solid" placeholder="" name="job_title" id="job_title" required/>
                                            <!--end::Input-->
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                        <div class="d-flex flex-column mb-7 fv-row">
                                            <!--begin::Label-->
                                            <label class="fs-6 fw-semibold mb-2">
                                                <span class="required">Role</span>
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <select name="role" id="role" aria-label="Select a Role" data-control="select2" data-placeholder="Select a Role..." data-dropdown-parent="#kt_modal_add_customer" class="form-select form-select-solid fw-bold" required>
                                                <option value="user">User</option>
                                                <option value="gr_user">GR User</option>
                                                <option value="so_admin">Sales Operations Admin</option>
                                                <option value="admin">Admin</option>
                                                <option value="super_admin">SuperAdmin</option>
                                            </select>
                                            <!--end::Input-->
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                        <div class="d-flex flex-column mb-7 fv-row">
                                            <!--begin::Label-->
                                            <label class="fs-6 fw-semibold mb-2">
                                                <span class="required">Status</span>
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <select name="status" id="status" aria-label="Select Status" data-control="select2" data-placeholder="Select status..." data-dropdown-parent="#kt_modal_add_customer" class="form-select form-select-solid fw-bold" required>
                                                <option value="1">Active</option>
                                                <option value="0">Inactive</option>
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
                                        <span class="indicator-label">Submit</span>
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
        </div>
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
        let datatable;
        let UserListTable = function () {
            // Define shared variables
            let table;

            // Private functions
            let initCustomerList = function () {
                // Set date data order
                const tableRows = table.querySelectorAll('tbody tr');

                // tableRows.forEach(row => {
                //     const dateRow = row.querySelectorAll('td');
                //     const realDate = moment(dateRow[5].innerHTML, "DD MMM YYYY, LT").format();
                //     dateRow[5].setAttribute('data-order', realDate);
                // });

                // Init datatable --- more info on datatables: https://datatables.net/manual/
                datatable = $(table).DataTable({
                    "info": false,
                    'order': [],
                    'columnDefs': [
                        { orderable: false, targets: 0 }, // Disable ordering on column 0 (checkbox)
                        { orderable: false, targets: 5 }, // Disable ordering on column 6 (actions)
                    ],
                    "ajax": {
                        "url": "{{ route('user_list') }}",
                        "type": "GET",
                    },
                    'columns': [
                        {data: 'user', name: 'user', className: 'd-flex align-items-center'},
                        {data: 'job_title', name: 'job_title'},
                        {data: 'role', name: 'role'},
                        {data: 'status', name: 'status'},
                        {data: 'last_login', name: 'last_login'},
                        {data: 'action', name: 'action'},
                    ]
                });

                // Re-init functions on every table re-draw -- more info: https://datatables.net/reference/event/draw
                datatable.on('draw', function () {
                    handleDeleteRows();
                    KTMenu.init(); // reinit KTMenu instances
                });
            }

            let loadData = function (id) {

                axios.post('{{ route('users_get_user') }}', {
                    id: id
                }, {
                    headers: {
                        'X-CSRF-TOKEN': '{{ @csrf_token() }}'
                    }
                })
                .then(function (response) {
                    $('#user_id').val(response.data.id);
                    $('#name').val(response.data.name);
                    $('#email').val(response.data.email);
                    $('#job_title').val(response.data.job_title);
                    $('#role').val(response.data.role);
                    $('#role').trigger('change');
                    $('#status').val(response.data.status);
                    $('#status').trigger('change');
                })
                .catch(function(error){
                    console.log(error);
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

                        let userId = d.getAttribute('data-delete-id');
                        console.log(userId);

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
                                    // Remove current row
                                axios.post('{{ route('users_delete') }}', {id: userId,}, {
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ @csrf_token() }}'
                                    }
                                }).then(function (response) {
                                    console.log(response);
                                    if(response.data.status) {
                                        Swal.fire({
                                            text: "Selected "+ customerName +" is deleted.",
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
                                    else
                                    {
                                        Swal.fire({
                                            text: "Error while deleting user - " + customerName,
                                            icon: "error",
                                            buttonsStyling: false,
                                            confirmButtonText: "Ok, got it!",
                                            customClass: {
                                                confirmButton: "btn fw-bold btn-primary",
                                            }
                                        });
                                    }
                                })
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

                const modifyButtons = table.querySelectorAll('[data-kt-customer-table-filter="modify_row"]');
                modifyButtons.forEach(d => {
                    // Delete button on click
                    d.addEventListener('click', function (e) {
                        e.preventDefault();

                        // Select parent row
                        const parent = e.target.closest('tr');

                        // Get customer name
                        const customerName = parent.querySelectorAll('td')[1].innerText;

                        let userId = d.getAttribute('data-modify-id');
                        console.log(userId);
                        loadData(userId);
                    })
                });
            }




            // Public methods
            return {
                init: function () {
                    table = document.querySelector('#kt_customers_table');

                    if (!table) {
                        return;
                    }

                    initCustomerList();
                    handleSearchDatatable();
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
                            'email': {
                                validators: {
                                    notEmpty: {
                                        message: 'Email is required'
                                    }
                                }
                            },
                            'job_title': {
                                validators: {
                                    notEmpty: {
                                        message: 'Job Title is required'
                                    }
                                }
                            },
                            'role': {
                                validators: {
                                    notEmpty: {
                                        message: 'Role is required'
                                    }
                                }
                            },
                            'status': {
                                validators: {
                                    notEmpty: {
                                        message: 'Status is required'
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
                $(form.querySelector('[name="job_title"]')).on('change', function() {
                    // Revalidate the field when an option is chosen
                    validator.revalidateField('job_title');
                });

                $(form.querySelector('[name="role"]')).on('change', function() {
                    // Revalidate the field when an option is chosen
                    validator.revalidateField('role');
                });

                $(form.querySelector('[name="status"]')).on('change', function() {
                    // Revalidate the field when an option is chosen
                    validator.revalidateField('status');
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
                                let id = $('#user_id').val();
                                let jobTitle = $('#job_title').val();
                                let role = $('#role').val();
                                let status = $('#status').val();
                                axios.post('{{ route('users_update') }}', {
                                    id: id,
                                    jobTitle: jobTitle,
                                    role: role,
                                    status: status,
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
                                            text: 'User Updated Successfully',
                                            icon: "success",
                                            buttonsStyling: false,
                                            confirmButtonText: "Ok",
                                            customClass: {
                                                confirmButton: "btn btn-primary"
                                            }
                                        });
                                        datatable.ajax.reload();
                                        modal.hide();
                                        form.reset();
                                    } else {
                                        Swal.fire({
                                            text: 'Error Occurred while updating User',
                                            icon: "error",
                                            buttonsStyling: false,
                                            confirmButtonText: "Ok",
                                            customClass: {
                                                confirmButton: "btn btn-primary"
                                            }
                                        });
                                    }
                                })
                                .catch(function (error){
                                    Swal.fire({
                                        text: 'Error Occurred: ' + error,
                                        icon: "error",
                                        buttonsStyling: false,
                                        confirmButtonText: "Ok",
                                        customClass: {
                                            confirmButton: "btn btn-primary"
                                        }
                                    });
                                })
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

        // On document ready
        $(document).ready(function () {
            UserListTable.init();
            KTModalCustomersAdd.init();
        });
    </script>
@endsection
