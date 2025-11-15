<?php

namespace Job\Interfaces;

interface JobInterface
{
    public function getAll($data);
    public function getDatatable($data);
}