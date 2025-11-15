<?php
return [
    'STATUS' => [
        "PENDING" => 'PENDING',
        "ACTIVE" => 'ACTIVE',
        "INACTIVE" => 'INACTIVE',
        "BLOCK" => 'BLOCK',
        "REJECT" => 'REJECT',
        "APPROVED" => 'APPROVED',
        "VISITED" => 'VISITED',
        "EXPIRED" => 'EXPIRED',
        "OPEN" => 'OPEN',
        "CLOSED" => 'CLOSED',
        "REJECTED" => 'REJECTED',
        "SHORTLISTED" => 'SHORTLISTED',
        "INTERVIEW" => 'INTERVIEW',
        "OFFER" => 'OFFER', // Added new status
        "HIRED" => 'HIRED',
        "ADMITTED" => 'ADMITTED',
        "FOllOWUP" => 'FOllOWUP',
        "SHORTLISTED" => 'SHORTLISTED',
        "CONTACTED" => 'CONTACTED',
        "ENROLLED" => 'ENROLLED',
    ],
    'VISIT_REASON' => [
        "ADMISSION" => 'ADMISSION',
        "INTERVIEW" => 'INTERVIEW',
        "PARENTS" => 'PARENTS',
        "OFFICE" => 'OFFICE',
    ],
    'PAYMENT_MODE' => [
        "ONLINE" => 'ONLINE',
        "CASH" => 'CASH',
        "CHEQUE" => 'CHEQUE',
        "GATEWAY" => 'GATEWAY',
    ],
    'PAYMENT_STATUS' => [
        "SUCCESS" => 'SUCCESS',
        "FAILED" => 'FAILED',
    ],
    "PERMISSIONS" => [
        'DEPARTMENT_MANAGEMENT' => [
            'read department' => 'View',
            'create department' => 'Create',
            'update department' => 'Edit',
            'delete department' => 'Delete',
            'export department data' => 'Export',
        ],
        'ROLE_MANAGEMENT' => [
            'read role' => 'View',
            'create role' => 'Create',
            'update role' => 'Edit',
            'delete role' => 'Delete',
            'export role data' => 'Export',
        ],
        'USER_MANAGEMENT' => [
            'read users' => 'View',
            'create users' => 'Create',
            'update users' => 'Edit',
            'delete users' => 'Delete',
            'export users data' => 'Export',
            'read usersDetails' => 'View Users Details',
        ],
        'DOCUMENT_MANAGEMENT' => [
            'create document' => 'Create Document',
            'read document' => 'View Document',
            'delete document' => 'delete Document',        
        ],
        'FACE_ATTENDANCE' => [
            'read face attendance' => 'View',
            'create face attendance' => 'Create',
            'update face attendance' => 'Edit',
            'delete face attendance' => 'Delete',
            'export face attendance data' => 'Export',
        ],
        'CIRCULAR_MANAGEMENT' => [
            'create circular' => 'Create',
            'read circular' => 'View',
            'delete circular' => 'delete',
        ],
        'LEAVE_TYPE' => [
            'create leave type' => 'Create',
            'read leave type' => 'View',
            'update leave type' => 'update',
            'delete leave type' => 'delete',
            'export leave type' => 'export',
        ],
        'LEAVE_APPROVAL' => [
            'second leave approval' => 'Second leave approval',
            'export leave data' => 'Export Leave',
        ],
        'LEAVE_BALANCE' => [
            'create leave balance' => 'create',
            'read leave balance' => 'View',
            'update leave balance' => 'update',
            'delete leave balance' => 'delete',
            'export leave balance data' => 'Export',
        ],
        'EVENT_MANAGEMENT' => [
            'create event' => 'create',
            'read event' => 'View',
            'update event' => 'update',
            'delete event' => 'delete',
            'export event data' => 'export',
        ],
        'HOLIDAY_MANAGEMENT' => [
            'create holiday' => 'create',
            'read holiday' => 'View',
            'update holiday' => 'update',
            'delete holiday' => 'delete',
            'export holiday data' => 'export',
        ],
        'SALARY_INCREMENT' => [
            'salary increment' => 'Manage salary increment',
            'export salary increment data' => 'Export Salary increment',
        ],
        'SALARY_SLIP_MANAGEMENT' => [
            'generate salary slip' => 'Manage salary slips',
            'export salary data' => 'Export Salaries (Bank & detailed)',
        ],

        'YEAR_MANAGEMENT' => [
            'create year' => 'create',
            'read year' => 'View',
            'update year' => 'update',
            'delete year' => 'delete',
        ],

        'ERP_SCHOOL_MANAGEMENT' => [
            'create erpschools' => 'create',
            'read erpschools' => 'View',
            'update erpschools' => 'update',
            'delete erpschools' => 'delete',
            'manage erpschools fees' => 'manage fees',
            'export erpschools data' => 'Export',
            'create invoice' => 'create invoice',
        ],

        'COMPANY_INVOICE' => [
            'create company invoice' => 'create',
            'read company invoice' => 'View',
            'update company invoice' => 'update',
            'delete company invoice' => 'delete',
            'read company invoice slip' => 'View Invoice Slip',
            'export company invoice data' => 'Export',
        ],

        'RANNDASS_ENQUIRY_MANAGEMENT' => [
            'create ranndassEnquiry' => 'Create',
            'read ranndassEnquiry' => 'View',
            'update ranndassEnquiry' => 'Edit',
            'delete ranndassEnquiry' => 'Delete',
            'export ranndassEnquiry data' => 'Export',
            'send ranndassEnquiry email' => 'Send Email',
        ],

        'PASSBOOK' => [
            'manage passbook' => 'view',
            'export passbook data' => 'Export',
        ],

        'EXPENSE_TYPE' => [
            'create expenseType' => 'create',
            'read expenseType' => 'View',
            'update expenseType' => 'update',
            'delete expenseType' => 'delete',
            'export expenseType data' => 'export',
        ],
        'EXPENSE_SUPPLIER' => [
            'create expenseSupplier' => 'create',
            'read expenseSupplier' => 'View',
            'update expenseSupplier' => 'update',
            'delete expenseSupplier' => 'delete',
            'export expenseSupplier data' => 'export',
        ],
        'EXPENSE_MANAGEMENT' => [
            'create expense' => 'create',
            'read expense' => 'View',
            'update expense' => 'update',
            'delete expense' => 'delete',
            'export expense data' => 'export',
        ],

        'CAREER_MANAGEMENT' => [
            'create career' => 'create',
            'read career' => 'View',
            'update career' => 'update',
            'delete career' => 'delete',
            'manage career followups' => 'manage followups',
            'export career data' => 'Export',
            'read careerStatues' => 'View careerStatues',
            'read careerDetails' => 'View Career Details',
            'update career followups' => 'Edit Followups',
            'delete career followups' => 'Delete Followups',
        ],

        'JOB_MANAGEMENT' => [
            'create job' => 'Create',
            'read job' => 'View',
            'delete job' => 'delete',
            'update job' => 'update',
        ],

        'ENQUIRY_MANAGEMENT' => [
            'create enquiry' => 'create',
            'read enquiry' => 'View',
            'update enquiry' => 'update',
            'delete enquiry' => 'delete',
            'manage enquiry followups' => 'manage followups',
            'export enquiry data' => 'export',
        ],
    ],
];
