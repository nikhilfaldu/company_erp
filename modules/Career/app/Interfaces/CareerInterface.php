<?php

namespace Career\Interfaces;

interface CareerInterface 
{
    public function getAll($filter);
    public function getDatatable($data);
}