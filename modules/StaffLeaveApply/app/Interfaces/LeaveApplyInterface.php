<?php

namespace StaffLeaveApply\Interfaces;

interface LeaveApplyInterface
{
    public function getAll($filter);
    public function getDatatable($data);
}