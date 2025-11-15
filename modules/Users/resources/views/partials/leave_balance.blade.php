<div class="tab-pane" id="leavebalance">
    <div class="card">
        <div class="card-body">
            <div class="generate-buttons">
                @can("create leave balance")
                <a id="addleavebalanceEntry" data-toggle="modal" data-target="#newleavebalanceEntry" href="#" class="btn btn-primary"><i class="fa fa-plus-square"></i>&nbsp; Add New Leave Balance</a>
                @endcan
            </div>
            <table id="leavebalance_table" class="table display table-striped table-borderless dt-responsive">
                <thead>
                    <tr>
                        <th class="desktop tablet mobile">Action</th>
                        <th class="desktop tablet mobile">UserName</th>
                        <th class="desktop tablet mobile">For Year</th>
                        <th class="desktop tablet">CL</th>
                        <th class="desktop tablet">RH</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr class="search-row">
                        <th class="desktop tablet mobile">Action</th>
                        <th class="desktop tablet mobile">UserName</th>
                        <th class="desktop tablet mobile">For Year</th>
                        <th class="desktop tablet">CL</th>
                        <th class="desktop tablet">RH</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>