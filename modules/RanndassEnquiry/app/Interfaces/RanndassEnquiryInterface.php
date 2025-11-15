<?php

namespace RanndassEnquiry\Interfaces;

interface RanndassEnquiryInterface
{
    public function getAll($data);
    public function getDatatable($data);
    public function markEmailSent($id);
}