@extends('layouts.app')
@section('title', 'Company Register')

@section('content')
<div class="page-wrapper bg-light-blue">
    <div class="content">
        <div class="page-header">
            <div class="add-item d-flex">
                <div class="page-title">
                    <div class="section-title mb-2">Company Register</div>
                </div>
            </div>
            <ul class="table-top-head">
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Pdf"><img
                            src="assets/img/icons/pdf.svg" alt="img"></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Excel"><img
                            src="assets/img/icons/excel.svg" alt="img"></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Refresh"><i
                            class="ti ti-refresh"></i></a>
                </li>
                <li>
                    <a data-bs-toggle="tooltip" data-bs-placement="top" title="Collapse" id="collapse-header"><i
                            class="ti ti-chevron-up"></i></a>
                </li>
            </ul>
            <div class="page-btn">
                <a href="{{ route('company.add') }}" class="btn btn-primary"><i
                        class="ti ti-circle-plus me-1"></i>Create Company</a>
            </div>
        </div>
        <div class="card">

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table datatable mb-0 table-bordered" id="companyTable">
                        <thead class="thead-light">
                            <tr>
                                <th>Sr No.</th>
                                <th>Company Name</th>
                                <th>Company Address</th>
                                <th>Pincode</th>
                                <th>Contact</th>
                                <th>Email</th>
                                <th>Registration</th>
                                <th>Expiry</th>
                                <th class="no-sort text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>


    </div>

</div>
@endsection

@push('scripts')

<script>
$(function(){

    // CSRF
    $.ajaxSetup({ headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')} });

    // Destroy existing if re-initialized
    if ($.fn.DataTable.isDataTable('#companyTable')) {
        $('#companyTable').DataTable().destroy();
    }

    let moduleType = 'all';

    // DataTable (shows categoryName returned by server)
    const table = $('#companyTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: { url: "{{ route('company.data') }}", dataSrc: 'data' },
        columns: [
            { data: null, orderable:false, searchable:false, render: (d,t,r,m)=> m.row + m.settings._iDisplayStart + 1 },
            { data: 'companyName', name: 'companyName' },
            { data: 'companyAddress', name: 'companyAddress' },
            { data: 'pincode', name: 'pincode', className: 'text-end' },
            { data: 'contactNo', name: 'contactNo', className: 'text-end' },
            { data: 'gmail', name: 'gmail', className: 'text-end' },
            { data: 'registrationDate', name: 'registrationDate', className: 'text-end' },
            { data: 'expiryDate', name: 'expiryDate', className: 'text-end' },
            { data: 'id', orderable:false, searchable:false, className:'text-center action-table-data',
                render: function(data) {
                    var editBtn = `
                        <a class="me-2 p-2" title="Edit" href="/company_register/edit/${data}">
                            <i data-feather="edit"></i>
                        </a>`;
                    var deleteBtn = `
                        <a class="p-2 btn-delete" href="#" data-id="${data}" title="Delete">
                            <i data-feather="trash-2"></i>
                        </a>`;
                    return `
                    <div class="edit-delete-action">
                        ${editBtn}
                        ${deleteBtn}
                    </div>`;
                }
            }
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        lengthMenu: [10,25,50,100],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"></div>',
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            lengthMenu: "Row Per Page _MENU_",
            paginate: { next: '<i class="ti ti-chevron-right"></i>', previous: '<i class="ti ti-chevron-left"></i>' }
        },
        drawCallback: function() {
            if (typeof feather !== 'undefined') feather.replace();
        }
    });

    // refresh
    $('#refreshBtn').on('click', function(){ table.ajax.reload(null,false); });

     // CSRF token for AJAX (also used in form submit)
        var csrf = $('meta[name="csrf-token"]').attr('content') || '{{ csrf_token() }}';

        // Delete
        $('#kt_company_table').on('click', '.btn-delete', function(){
            var id = $(this).data('id');
            Swal.fire({
                text: "Are you sure to Delete This Company?",
                icon: "question",
                showCancelButton: true,
                cancelButtonText: 'No',
                buttonsStyling: false,
                confirmButtonText: "Yes",
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger'
                }
            }).then(function (result) {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ url('company_register') }}/"+id,
                        type: 'DELETE',
                        data: {_token: csrf},
                        success: function(res){
                            table.ajax.reload();
                             toastr.success(res.message || 'Deleted');
                        },
                        error: function(xhr){  toastr.error('Delete failed'); }
                    });
                }
            });
        });


}); // end ready
</script>
@endpush
