<table>
    <thead>
        <tr>
            <th><b>Short Name</b></th>
            <th><b>Name</b></th>
            <th><b>Image</b></th>
            <th><b>Father Name</b></th>
            <th><b>Mother Name</b></th>
            <th><b>Marital Status</b></th>
            <th><b>Spouse Name</b></th>
            <th><b>Religion</b></th>
            <th><b>Category</b></th>
            <th><b>Gender</b></th>
            <th><b>Date of Birth</b></th>
            <th><b>Blood Group</b></th>
            <th><b>Cast</b></th>
            <th><b>Home Town</b></th>
            <th><b>Birth Place</b></th>
            <th><b>Mother Tongue</b></th>
            <th><b>Mobile Number</b></th>
            <th><b>Alternate Mobile Number</b></th>
            <th><b>Email</b></th>
            <th><b>Present Address</b></th>
            <th><b>Permanent Address</b></th>
            <th><b>Department</b></th>
            <th><b>School</b></th>
            <th><b>Employee Type</b></th>
            <th><b>Designation</b></th>
            <th><b>Joining Date</b></th>
            <th><b>Current Activity</b></th>
            <th><b>Subjects Taught</b></th>
            <th><b>Teaching Experience</b></th>
            <th><b>Other Experience</b></th>
            <th><b>Total Experience</b></th>
            <th><b>Staff Code</b></th>
            <th><b>School Time</b></th>
            <th><b>Bank</b></th>
            <th><b>Bank Branch</b></th>
            <th><b>Bank Account Number</b></th>
            <th><b>Name as per Bank Account</b></th>
            <th><b>PAN Number</b></th>
            <th><b>Aadhar Number</b></th>
            <th><b>EPF Number</b></th>
            <th><b>EPF Join Date</b></th>
            <th><b>Nominee Name</b></th>
            <th><b>Nominee Relation</b></th>
            <th><b>Nominee Date of Birth</b></th>
            <th><b>Status</b></th>
        </tr>
    </thead>
    <tbody>
        @foreach ($datas as $ld)
            <tr>
                <td>{{ $ld->short_name }}</td>
                <td>{{ $ld->name }}</td>
                <td>{{ $ld->image }}</td>
                <td>{{ $ld->father_name }}</td>
                <td>{{ $ld->mother_name }}</td>
                <td>{{ $ld->marital_status }}</td>
                <td>{{ $ld->spouse_name }}</td>
                <td>{{ $ld->religion }}</td>
                <td>{{ $ld->category }}</td>
                <td>{{ $ld->gender }}</td>
                <td>{{ $ld->date_of_birth }}</td>
                <td>{{ $ld->blood_group }}</td>
                <td>{{ $ld->cast }}</td>
                <td>{{ $ld->home_town }}</td>
                <td>{{ $ld->birth_place }}</td>
                <td>{{ $ld->mother_tongue }}</td>
                <td>{{ $ld->mobile_number }}</td>
                <td>{{ $ld->alternate_mobile_number }}</td>
                <td>{{ $ld->email }}</td>
                <td>{{ $ld->present_address }}</td>
                <td>{{ $ld->permanent_address }}</td>
                <td>{{ $ld->dept_name }}</td>
                <td>{{ $ld->school }}</td>
                <td>{{ $ld->employee_type }}</td>
                <td>{{ $ld->designation }}</td>
                <td>{{ $ld->joining_date }}</td>
                <td>{{ $ld->current_activity }}</td>
                <td>{{ $ld->subjects_taught }}</td>
                <td>{{ $ld->teaching_experience }}</td>
                <td>{{ $ld->other_experience }}</td>
                <td>{{ $ld->total_experience }}</td>
                <td>{{ $ld->staff_code }}</td>
                <td>{{ $ld->school_time }}</td>
                <td>{{ $ld->bank }}</td>
                <td>{{ $ld->bank_branch }}</td>
                <td>{{ $ld->bank_ac_number }}</td>
                <td>{{ $ld->name_as_per_bank_account }}</td>
                <td>{{ $ld->pan_number }}</td>
                <td>{{ $ld->aadhar_number }}</td>
                <td>{{ $ld->epf_number }}</td>
                <td>{{ $ld->epf_join_date }}</td>
                <td>{{ $ld->nominee_name }}</td>
                <td>{{ $ld->nominee_relation }}</td>
                <td>{{ $ld->nominee_dob }}</td>
                <td>{{ $ld->status }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
