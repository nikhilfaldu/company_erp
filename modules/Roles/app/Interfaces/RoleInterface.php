<?php

namespace Roles\Interfaces;

interface RoleInterface
{
    public function getAll();
    public function getDatatable($data);
}