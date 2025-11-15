<div class="tab-pane" id="documents">
    <div class="card">
        <div class="card-body">
            <div class="generate-buttons">
                @can('create document')
                    <a id="addStudentDocument" data-toggle="modal" data-target="#newDocumentEntry" href="#"
                        class="btn btn-primary"><i class="fa fa-plus-square"></i> Add New Document</a>
                @endcan
            </div>
            <table id="studentDocumentsTable" class="table display table-striped table-borderless dt-responsive">
                <thead>
                    <tr>
                        <th class="desktop tablet mobile">Action</th>
                        <th class="desktop tablet mobile">Name</th>
                        <th class="desktop tablet mobile">Document Name</th>
                        <th class="desktop tablet mobile">File</th>
                        <th class="desktop tablet">Category</th>
                        <th class="desktop tablet">Description</th>
                        <th class="desktop tablet">Created By</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr class="search-row">
                        <th class="desktop tablet mobile">Action</th>
                        <th class="desktop tablet mobile">Name</th>
                        <th class="desktop tablet mobile">Document Name</th>
                        <th class="desktop tablet mobile">File</th>
                        <th class="desktop tablet">Category</th>
                        <th class="desktop tablet">Description</th>
                        <th class="desktop tablet">Created By</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
