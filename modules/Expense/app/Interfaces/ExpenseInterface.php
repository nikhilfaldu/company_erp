<?php

namespace Expense\Interfaces;

interface ExpenseInterface
{
    public function getAll($data);
    public function getDatatable($data);
}