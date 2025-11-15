<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="generate-buttons">
                            @can('create invoice')  
                                <a id="addInvoiceEntry" 
                                   data-toggle="modal" 
                                   data-target="#newInvoiceEntry" 
                                   href="#" 
                                   class="btn btn-primary" 
                                   data-school-id="{{ $school_id }}">
                                    <i class="fa fa-plus-square"></i> Add New Invoice Entry
                                </a>
                            @endcan 
                            @can('export erpschools data')
                                <button class="btn btn-dark exportData"><i class="fa fa-file-excel"></i> Export</button>
                            @endcan
                        </div>
                        <table id="invoice_table" class="table display table-striped table-borderless dt-responsive">
                            <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>Invoice Date</th>
                                    <th>State</th>
                                    <th>GST No</th>
                                    <th>Pan No</th>
                                    <th>No Of Student</th>
                                    <th>Rate</th>
                                    <th>Discount</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr class="search-row">
                                    <th>Action</th>
                                    <th>Invoice Date</th>
                                    <th>State</th>
                                    <th>GST No</th>
                                    <th>Pan No</th>
                                    <th>No Of Student</th>
                                    <th>Rate</th>
                                    <th>Discount</th>
                                </tr>
                            </tfoot>
                        </table>
                        <div class="modal" id="newInvoiceEntry" role="dialog" aria-labelledby="roleModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h3 id="modeltitle" class="box-title popup-title m-0">Add New Entry</h3>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">×</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div id="createContent"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@section('scripts')
<script>
    var invoicesRoute = {
        index: "{{ route('invoice.index') }}",
        create: "{{ route('invoice.create') }}",
        delete: "{{ route('invoice.destroy', ':did') }}", 
        edit: "{{ route('invoice.edit', ':id') }}",
        export: "{{ route('export-ERPSchools') }}",
    };
    
    var schoolId = "{{ $school_id }}";

</script>
<script src="{{ asset(mix('js/page-level-js/erpSchools/invoice/index.js')) }}"></script>
<script src="{{ asset(mix('js/page-level-js/erpSchools/renewals.js')) }}"></script>

@endsection