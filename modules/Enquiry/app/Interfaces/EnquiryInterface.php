<?php

namespace Enquiry\Interfaces;

interface EnquiryInterface 
{
    public function getAll($filter);
    public function getDatatable($data);
}