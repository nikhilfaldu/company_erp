<div class="modal" id="exportBankreport" tabindex="-1" role="dialog" aria-labelledby="roleModalLabel"
aria-hidden="true">
<div class="modal-dialog" role="document">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modeltitle" class="box-title popup-title m-0">Export Bank Report</h3>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <div class="card">
                <!-- /.card-header -->
                <div class="card-body">
                    <form action="{{ route('export-salary-report') }}">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <select class="form-control select2" name="month" aria-invalid="false">
                                        @foreach ($monthdropdown as $month)
                                            <option value="{{ $month->for_month }}">
                                                {{ $month->for_month }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <button type="submit" style="line-height: 24px !important;"
                                        class="btn btn-primary">Export</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>
</div>