const mix = require('laravel-mix');
mix.disableNotifications();
/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.combine([
'public/assets/css/adminlte.min.css',
'public/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css',
'public/plugins/datatables-responsive/css/responsive.bootstrap4.min.css',
'public/plugins/datatables-buttons/css/buttons.bootstrap4.min.css',
'public/plugins/select2/css/select2.min.css',
'public/plugins/calendar/calendar-main.min.css',
'public/plugins/toastr/toastr.min.css',
'public/plugins/jquery-ui/jquery-ui.css',
'public/plugins/timepicker/timepicker.min.css',
'public/assets/css/style.css', 'public/assets/css/darkMode.css'], 'public/build/css/common-build.css').version();

mix.combine(['public/plugins/jquery/jquery.min.js',
'public/plugins/bootstrap/js/bootstrap.bundle.min.js',
'public/plugins/datatables/jquery.dataTables.min.js',
'public/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js',
'public/plugins/datatables-responsive/js/dataTables.responsive.min.js',
'public/plugins/datatables-responsive/js/responsive.bootstrap4.min.js',
'public/plugins/select2/js/select2.full.min.js',
'public/plugins/jquery-validation/jquery.validate.min.js',
'public/plugins/jquery-validation/additional-methods.min.js',
'public/plugins/calendar/calendar-main.min.js',
'public/plugins/toastr/toastr.min.js',
'public/assets/js/adminlte.min.js',
'public/plugins/jquery-ui/jquery-ui.js',
'public/assets/js/dayjs.min.js',
'public/plugins/moment/moment.min.js',
'public/plugins/timepicker/timepicker.js',
'public/plugins/sweetalert/sweetalert2@11.js',
'public/vendor/jsvalidation/js/jsvalidation.min.js',
'public/assets/js/custom.js'], 'public/build/js/common-build.js').version();


mix.js('modules/AnnualCalendar/resources/views/js/index.js', 'public/js/page-level-js/annualCalendar').version();

mix.js('modules/Holiday/resources/views/js/index.js', 'public/js/page-level-js/holiday').version();
mix.js('modules/Holiday/resources/views/js/create.js', 'public/js/page-level-js/holiday').version();

mix.js('modules/Event/resources/views/js/index.js', 'public/js/page-level-js/event').version();
mix.js('modules/Event/resources/views/js/create.js', 'public/js/page-level-js/event').version();

mix.js('modules/Circulars/resources/views/js/index.js', 'public/js/page-level-js/circulars').version();
mix.js('modules/Circulars/resources/views/js/create.js', 'public/js/page-level-js/circulars').version();

mix.js('modules/Job/resources/views/js/index.js', 'public/js/page-level-js/Job').version();
mix.js('modules/Job/resources/views/js/create.js', 'public/js/page-level-js/Job').version();
mix.js('modules/Job/resources/views/js/edit.js', 'public/js/page-level-js/Job').version();


mix.js('modules/StaffLeaveType/resources/views/js/index.js', 'public/js/page-level-js/leavetype').version();

mix.js('modules/Users/resources/views/js/index.js', 'public/js/page-level-js/users').version();
mix.js('modules/Users/resources/views/js/show.js', 'public/js/page-level-js/users').version();
mix.js('modules/Users/resources/views/js/users.js', 'public/js/page-level-js/users').version();

mix.js('modules/Document/resources/views/js/index.js', 'public/js/page-level-js/documents').version();
mix.js('modules/Document/resources/views/js/create.js', 'public/js/page-level-js/documents').version();

mix.js('modules/Department/resources/views/js/index.js', 'public/js/page-level-js/department').version();
mix.js('modules/Department/resources/views/js/create.js', 'public/js/page-level-js/department').version();
mix.js('modules/Department/resources/views/js/edit.js', 'public/js/page-level-js/department').version();

mix.js('modules/Roles/resources/views/js/index.js', 'public/js/page-level-js/role').version();

mix.js('modules/Career/resources/views/js/index.js', 'public/js/page-level-js/Career').version();
mix.js('modules/Career/resources/views/js/create.js', 'public/js/page-level-js/Career').version();
mix.js('modules/Career/resources/views/js/edit.js', 'public/js/page-level-js/Career').version();
mix.js('modules/Career/resources/views/js/followups.js', 'public/js/page-level-js/Career').version();


mix.js('modules/SalaryGenerate/resources/views/salarydetails/js/index.js', 'public/js/page-level-js/salarydetails').version();

mix.js('modules/StaffLeaveApproval/resources/views/js/firstleave.js', 'public/js/page-level-js/leaveapproval').version();
mix.js('modules/StaffLeaveApproval/resources/views/js/secondleave.js', 'public/js/page-level-js/leaveapproval').version();

mix.js('modules/StaffLeaveApply/resources/views/js/index.js', 'public/js/page-level-js/leaveapply').version();
mix.js('modules/StaffLeaveApply/resources/views/js/create.js', 'public/js/page-level-js/leaveapply').version();

mix.js('modules/StaffLeaveBalance/resources/views/js/index.js', 'public/js/page-level-js/leavebalance').version();
mix.js('modules/StaffLeaveBalance/resources/views/js/create.js', 'public/js/page-level-js/leavebalance').version();
mix.js('modules/StaffLeaveBalance/resources/views/js/edit.js', 'public/js/page-level-js/leavebalance').version();

mix.js('modules/SalaryGenerate/resources/views/salarygenerate/js/index.js', 'public/js/page-level-js/salarygenerate').version();
mix.js('modules/SalaryGenerate/resources/views/salarygenerate/js/show.js', 'public/js/page-level-js/salarygenerate').version();
mix.js('modules/SalaryGenerate/resources/views/salarygenerate/js/usersalarylist.js', 'public/js/page-level-js/salarygenerate').version();

mix.js('modules/SalaryIncrement/resources/views/js/index.js', 'public/js/page-level-js/salaryincrements').version();
mix.js('modules/SalaryIncrement/resources/views/js/show.js', 'public/js/page-level-js/salaryincrements').version();
mix.js('modules/SalaryIncrement/resources/views/js/create.js', 'public/js/page-level-js/salaryincrements').version();




mix.js('modules/Years/resources/views/js/index.js', 'public/js/page-level-js/AcademicSetup/Years').version();
mix.js('modules/Years/resources/views/js/create.js', 'public/js/page-level-js/AcademicSetup/Years').version();
mix.js('modules/Years/resources/views/js/edit.js', 'public/js/page-level-js/AcademicSetup/Years').version();

mix.js('modules/ExpenseType/resources/views/js/create.js', 'public/js/page-level-js/ExpenseType').version();
mix.js('modules/ExpenseType/resources/views/js/index.js', 'public/js/page-level-js/ExpenseType').version();

mix.js('modules/ExpenseSupplier/resources/views/js/create.js', 'public/js/page-level-js/ExpenseSupplier').version();
mix.js('modules/ExpenseSupplier/resources/views/js/index.js', 'public/js/page-level-js/ExpenseSupplier').version();

mix.js('modules/Expense/resources/views/js/index.js', 'public/js/page-level-js/Expense').version();

mix.js('modules/Passbook/resources/views/js/index.js', 'public/js/page-level-js/Passbook').version();

mix.js('modules/ERPSchools/resources/views/js/index.js', 'public/js/page-level-js/erpSchools').version();
mix.js('modules/ERPSchools/resources/views/js/create.js', 'public/js/page-level-js/erpSchools').version();
mix.js('modules/ERPSchools/resources/views/js/renewals.js', 'public/js/page-level-js/erpSchools').version();


mix.js('modules/ERPSchools/resources/views/Invoice/js/index.js', 'public/js/page-level-js/erpSchools/invoice').version();
mix.js('modules/ERPSchools/resources/views/Invoice/js/create.js', 'public/js/page-level-js/erpSchools/invoice').version();
mix.js('modules/ERPSchools/resources/views/Invoice/js/edit.js', 'public/js/page-level-js/erpSchools/invoice').version();

mix.js('modules/RanndassEnquiry/resources/views/js/index.js', 'public/js/page-level-js/ranndassEnquiry').version();
mix.js('modules/RanndassEnquiry/resources/views/js/create.js', 'public/js/page-level-js/ranndassEnquiry').version();
mix.js('modules/RanndassEnquiry/resources/views/js/edit.js', 'public/js/page-level-js/ranndassEnquiry').version();

mix.js('modules/CompanyInvoice/resources/views/js/index.js', 'public/js/page-level-js/CompanyInvoice').version();
mix.js('modules/CompanyInvoice/resources/views/js/create.js', 'public/js/page-level-js/CompanyInvoice').version();
mix.js('modules/CompanyInvoice/resources/views/js/edit.js', 'public/js/page-level-js/CompanyInvoice').version();

mix.js('modules/FaceAttendance/resources/views/js/index.js', 'public/js/page-level-js/FaceAttendance').version();

mix.js('modules/Enquiry/resources/views/js/index.js', 'public/js/page-level-js/Enquiry').version();
mix.js('modules/Enquiry/resources/views/js/create.js', 'public/js/page-level-js/Enquiry').version();
mix.js('modules/Enquiry/resources/views/js/edit.js', 'public/js/page-level-js/Enquiry').version();
mix.js('modules/Enquiry/resources/views/js/followups.js', 'public/js/page-level-js/Enquiry').version();
