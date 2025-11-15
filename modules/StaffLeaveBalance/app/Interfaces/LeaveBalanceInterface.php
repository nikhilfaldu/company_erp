<?php

namespace StaffLeaveBalance\Interfaces;

interface LeaveBalanceInterface
{
    public function getAll($filter);
    public function getDatatable($data);
}