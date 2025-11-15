<?php

namespace StaffLeaveType\Interfaces;

interface LeaveTypeInterface
{
    public function getAll();
    public function getDatatable($data);
}