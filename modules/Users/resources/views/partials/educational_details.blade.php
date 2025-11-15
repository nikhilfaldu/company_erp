<div class="row">
    <div class="col-md-12">
        {!! Form::open(['route' => ['users.updateEducationalDetails', $users->id], 'method' => 'PUT', 'id' => 'educationDetailsForm']) !!}
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Educational Details</h3>
            </div>
            <div class="table-responsive p-4">
              <table class="table table-bordered w-100 text-center">
                  <thead class="bg-primary text-white">
                      <tr>
                          <th>College/School Name</th>
                          <th>Degree</th>
                          <th>Percentage</th>
                          <th>Pass Out Year</th>
                          <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>
                      @foreach($users->educationalDetails as $edu)
                      <tr id="row_{{ $edu->id }}">
                          <td>{{ $edu->college_school_name }}</td>
                          <td>{{ $edu->degree }}</td>
                          <td>{{ $edu->percentage }}</td>
                          <td>{{ $edu->pass_out_year }}</td>
                          <td><button type="button" class="deleteEducationEntry btn btn-dark" title="Delete" data-deleteeventid="{{$edu->id}}"><i class="fa fa-trash text-white"></i></button></td>
                      </tr>
                      @endforeach
                  </tbody>
              </table>
            </div>
            <h5 class="m-3">Add New Educational Details</h5>
            <div class="card-body">
                <div class="form-group">
                  <div class="table-responsive">
                    <table id="dynamic_field" class="table table-bordered text-center w-100">
                        <thead class="bg-primary text-white">
                            <tr>
                              <th>College/School Name</th>
                              <th>Degree</th>
                              <th>Percentage</th>
                              <th>Pass Out Year</th>
                              <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{!! Form::text('college_school_name[]', null, ['class' => 'form-control w-100 px-2', 'placeholder' => 'Enter School-College Name','id' => 'college_school_name']) !!}</td>
                                <td>{!! Form::text('degree[]', null, ['class' => 'form-control w-100 px-2', 'placeholder' => 'Enter your Degree', 'id' => 'degree']) !!}</td>
                                <td>{!! Form::text('percentage[]', null, ['class' => 'form-control w-100 px-2', 'placeholder' => 'Enter Percentage', 'id' => 'percentage']) !!}</td>
                                <td>{!! Form::text('pass_out_year[]', null, ['class' => 'form-control w-100 px-2', 'placeholder' => 'Enter Pass Out Year', 'id' => 'pass_out_year']) !!}</td>
                                <td>
                                    <button type="button" name="add" id="add" class="btn btn-dark">
                                        <i class="fa fa-plus text-white"></i>
                                    </button>
                                </td>  
                            </tr>
                        </tbody>
                    </table>
                </div>
                </div>
                {!! Form::submit('Update Educational Details', ['class' => 'btn btn-primary', 'id'=>'updateEducationalDetails']) !!}
            </div>
        </div>
        {!! Form::close() !!}
    </div>
</div>