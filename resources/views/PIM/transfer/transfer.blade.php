@extends('../layout/' . $layout)

@section('subhead')
    <title>Employee Transfer</title>
    <style>
        .transfer-container { background: #f8fafc; padding: 15px; }

        .page-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px; padding: 15px 20px; margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.2);
            display: flex; flex-wrap: wrap; align-items: center;
            justify-content: space-between; gap: 12px;
        }
        .page-header h2 { color: #fff; font-weight: 600; font-size: 22px; margin: 0; }

        .card-box {
            background: #fff; border-radius: 12px; padding: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06); margin-bottom: 15px;
        }

        .badge-status {
            padding: 3px 10px; border-radius: 6px;
            font-size: 12px; font-weight: 600; white-space: nowrap;
        }
        .badge-scheduled { background: #ffedd5; color: #9a3412; }
        .badge-applied   { background: #dbeafe; color: #1e40af; }
        .badge-cancelled { background: #e4e6f2; color: #4a5568; }

        .btn-transfer {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            min-height: 40px; padding: 0 16px; border: 1px solid #e2e8f0;
            border-radius: 8px; background: #fff; color: #667eea;
            font: inherit; font-size: 14px; font-weight: 600; cursor: pointer;
            text-decoration: none;
        }
        .btn-transfer.primary {
            border: 0; background: #15803d; color: #fff;
            min-height: 40px; border-radius: 8px; font-size: 14px; padding: 0 18px;
        }
        .btn-transfer.primary:hover { color: #fff; opacity: 0.95; }
        .btn-transfer.danger { color: #b42318; }

        /* Wrap changes column */
        #transferTable td.changes-col {
            white-space: normal !important;
            word-wrap: break-word;
            word-break: break-word;
            min-width: 220px;
            max-width: 380px;
        }

        #transferTable td {
            vertical-align: middle;
        }

        /* PIM List matching DataTable border & row styles */
        #transferTable.table {
            border-collapse: collapse !important;
            border: 1px solid #e2e8f0 !important;
        }

        #transferTable.table-bordered th,
        #transferTable.table-bordered td {
            border: 1px solid #e2e8f0 !important;
            vertical-align: middle;
            padding: 10px 14px;
        }

        /* Header style */
        #transferTable thead th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: 13px;
            border-bottom: 2px solid #cbd5e1 !important;
        }

        /* Alternating zebra row colors */
        #transferTable.table-striped tbody tr:nth-of-type(odd) {
            background-color: #f8fafc;
        }

        #transferTable.table-striped tbody tr:nth-of-type(even) {
            background-color: #ffffff;
        }

        /* Row hover effect */
        #transferTable.table-hover tbody tr:hover {
            background-color: #f1f5f9 !important;
        }

        /* Select2 Custom Styling */
        .select2-container {
            width: 100% !important;
        }
        .select2-container--default .select2-selection--single {
            height: 42px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            background-color: #fff;
            font-size: 14px;
            position: relative;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #1e293b;
            padding-left: 12px;
            padding-right: 55px;
            line-height: normal;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            width: 100%;
        }
        .select2-container--default .select2-selection--single .select2-selection__clear {
            position: absolute !important;
            right: 28px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            float: none !important;
            margin: 0 !important;
            font-size: 16px;
            color: #94a3b8;
            cursor: pointer;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 6px;
            line-height: 1;
        }
        .select2-container--default .select2-selection--single .select2-selection__clear:hover {
            color: #ef4444;
        }
        .select2-container--default .select2-selection--single .select2-selection__clear::after {
            content: "|";
            color: #cbd5e1;
            font-size: 14px;
            font-weight: 300;
            cursor: default;
            pointer-events: none;
            margin-left: 4px;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px;
            right: 8px;
            position: absolute;
            top: 0;
        }
        .select2-dropdown {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            font-size: 14px;
        }

        .transfer-btn {
            min-width: 130px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: #fff;
            transition: transform 0.2s ease;
        }

        .transfer-btn:hover,
        .transfer-btn:focus {
            color: #fff !important;
            text-decoration: none;
        }

        .loading-state {
            text-align: center;
            padding: 40px 20px;
            color: #718096;
        }

        .loading-state i {
            font-size: 36px;
            color: #667eea;
            margin-bottom: 15px;
        }
        
    </style>
@endsection

@section('subcontent')
<div class="transfer-container">

    {{-- Header --}}
    <!-- <div class="page-header">
        <div>
            <div style="font-size:13px;color:rgba(255,255,255,.7);margin-bottom:4px">PIM / Transfer</div>
            <h2>Employee Transfer</h2>
        </div>
    </div> -->

    <div class="intro-y d-flex flex-column flex-sm-row align-items-center mb-4">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Employee Transfer List</h2>
        <div class="w-sm-auto d-flex">
            <a href="{{ route('transfer.create') }}"
                class="btn-hover-sm color-5 hvr-grow transfer-btn"
                id="listNewBtn">
                    + New transfer
            </a>
        </div>

    </div>

    <!-- <div class="intro-y d-flex flex-column flex-sm-row align-items-center mb-4">
        <h2 class="fs-lg fw-medium me-auto" style="margin-left:3px;">Employee Transfer List</h2>
    </div> -->

    {{-- ===== SCHEDULED & HISTORY VIEW ===== --}}
    <div id="viewList">
        <div class="card-box" style="margin-bottom:15px;">
            <div class="row align-items-center">
                <div class="col-md-4 col-12">
                    <select class="form-control" id="filterStatus">
                        <option value="">All statuses</option>
                        <option>Scheduled</option>
                        <option>Applied</option>
                        <option>Cancelled</option>
                    </select>
                </div>
                {{-- Button aligned to the right --}}
                <!-- <div class="col-md-8 col-12 text-end mt-2 mt-md-0">
                    <a href="{{ route('transfer.create') }}" class="btn-transfer primary" id="listNewBtn">+ New transfer</a>
                </div> -->
            </div>
        </div>
        <div class="card-box p-5">
            <div class="table-responsive">
                <table id="transferTable" width="100%" class="table table-responsive border table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th class="all">Employee</th>
                            <th>What changes</th>
                            <th>Effective</th>
                            <th>Applied in portal</th>
                            <th>Status</th>
                            <th class="all" style="width: 90px; text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
$(document).ready(function(){
    var CSRF = '{{ csrf_token() }}';

    // 1. Load history table immediately on page load
    loadHistory();

    // ===== HISTORY TABLE =====
    var historyTable;
    function loadHistory(){
        if(historyTable){ historyTable.ajax.reload(); return; }
        historyTable = $('#transferTable').DataTable({
            ajax: {url: '{{ route("transfer.data") }}', dataSrc: 'data'},
            drawCallback: function () {
                initTooltips('#transferTable');
            },
            columns: [
                {
                    data: null, 
                    className: 'all',
                    responsivePriority: 2,
                    orderable: false, 
                    render: function(d){ 
                        // var codeAndCompany = d.emp_code ? d.emp_code : '';
                        // if (d.company_name) {
                        //     codeAndCompany += ' | ' + d.company_name;
                        // }
                        // return '<div style="font-weight:600; font-size:14px;">' + (d.emp_name || '—') + '</div>' +
                        //        '<div style="font-size:12px; color:#667eea; margin-top:2px;">' + codeAndCompany + '</div>'; 

                        var nameHtml    = '<div style="font-weight:600; font-size:14px;">' + (d.emp_name || '—') + '</div>';
                        var codeHtml    = d.emp_code ? '<div style="font-size:12px; color:#667eea; margin-top:2px;">' + d.emp_code + '</div>' : '';
                        var companyHtml = d.company_name ? '<div style="font-size:12px; color:#64748b; margin-top:2px;">' + d.company_name + '</div>' : '';
                        return nameHtml + codeHtml + companyHtml;
                    }
                },
                {
                    data: 'changes',
                    className: 'changes-col',
                    orderable: false, 
                    render: function(data){
                        if (!data) return '<span style="color:#a0aec0">—</span>';
                        // Split comma-separated changes and show each on its own line:
                        var items = data.split(', ');
                        return items.map(function(item){
                            return '<div style="font-size:13px; line-height:1.45; margin-bottom:4px;">• ' + item + '</div>';
                        }).join('');
                    }
                },
                {data: 'effective_date'},
                {data: 'action_date'},
                {
                    data: null, 
                    orderable: false, 
                    render: function(d){
                        var cls = d.status==='Scheduled'?'badge-scheduled':d.status==='Applied'?'badge-applied':'badge-cancelled';
                        return '<span class="badge-status '+cls+'">'+d.status+'</span>';
                    }
                },
                {
                    data: null, 
                    className: 'all text-center',
                    responsivePriority: 1, // Highest priority: never hidden
                    orderable: false,
                    // render: function(d){
                    //     if(d.status==='Scheduled') {
                    //         return '<button class="btn-transfer danger cancel-btn" data-id="'+d.id+'">Cancel</button>';
                    //     }
                    //     return '<span style="color:#a0aec0">—</span>';
                    // }

                    render: function(d){
                        if (d.status === 'Scheduled') {
                            return ActionButton.group([
                                {
                                    type: 'edit',
                                    href: '/transfer/' + d.id + '/edit',
                                    tooltip: 'Edit Transfer',
                                    className: 'action-btn-edit edit-btn',
                                    attr: 'data-id="' + d.id + '"'
                                },
                                {
                                    type: 'delete',
                                    icon: 'fa-solid fa-ban',
                                    tooltip: 'Cancel Transfer',
                                    href: 'javascript:;',
                                    className: 'action-btn-delete cancel-btn',
                                    attr: 'data-id="' + d.id + '"'
                                }
                            ]);
                        } else if (d.status === 'Applied' || d.status === 'Cancelled') {
                            return ActionButton.group([
                                {
                                    type: 'view',
                                    href: '/transfer/' + d.id + '/view',
                                    tooltip: 'View Details',
                                    className: 'action-btn-view view-btn',
                                    attr: 'data-id="' + d.id + '"'
                                }
                            ]);
                        }
                        return '<span style="color:#a0aec0">—</span>';
                    }
                }
            ],
            order: [[2, 'desc']],
            responsive: true,
            language: {
                zeroRecords: '<div class="loading-state"><i class="fa fa-searchfa fa-inbox fa-3x mb-3 opacity-50"></i><div>No employees found</div></div>',
                loadingRecords: '<div class="loading-state"><i class="fa fa-spinner fa-spin"></i><div>Loading employees...</div></div>',
                processing: '<div class="loading-state"><i class="fa fa-spinner fa-spin"></i><div>Processing...</div></div>'
            },
        });
    }

    // Edit click handler
    $(document).on('click', '.edit-btn', function(e){
        var id = $(this).data('id');
        window.location.href = '/transfer/' + id + '/edit';
    });
    // View click handler
    $(document).on('click', '.view-btn', function(){
        var id = $(this).data('id');
        // Open view modal or navigate to view/details route, e.g.:
        window.location.href = '/transfer/' + id + '/view';
    });

    // Cancel transfer handler
    $(document).on('click', '.cancel-btn', function(){
        var id   = $(this).data('id');
        var name = $(this).closest('tr').find('td:first-child div:first-child').text().trim();

        showConfirmModal({
            title: 'Cancel this transfer?',
            message: 'This will cancel the scheduled transfer for <strong>' + (name || 'this employee') + '</strong>.',
            confirmText: 'Yes, cancel transfer',
            type: 'danger',
            onConfirm: function(modal, submitBtn){
                submitBtn.disabled = true;
                var submitText = submitBtn.querySelector('#commonConfirmSubmitText');
                if (submitText) submitText.textContent = 'Cancelling...';

                $.ajax({
                    url: '/transfer/cancel/' + id,
                    type: 'POST',
                    headers: {'X-CSRF-TOKEN': CSRF},
                    success: function(res){
                        modal.hide();
                        if(res.types === 's'){
                            iziToast.success({message: res.messege, position: 'topRight'});
                            historyTable.ajax.reload();
                        } else {
                            iziToast.error({message: res.messege, position: 'topRight'});
                        }
                    },
                    error: function(){
                        modal.hide();
                        iziToast.error({message: 'Something went wrong. Please try again.', position: 'topRight'});
                    }
                });
            }
        });
    });

    // Make Status Filter searchable
    $('#filterStatus').select2({
        placeholder: "All statuses",
        allowClear: true,
        width: '100%'
    });
    // Make sure change event triggers DataTables filter
    $('#filterStatus').on('change', function(){
        if(historyTable) {
            historyTable.column(4).search($(this).val()).draw();
        }
    });

    $('#filterSearch').on('input', function(){
        if(historyTable) historyTable.search($(this).val()).draw();
    });
});
</script>
@endsection
