<?php

namespace Users\Interfaces;

interface UserInterface
{
    public function getAll($filter);
    public function getDatatable($data);
}
