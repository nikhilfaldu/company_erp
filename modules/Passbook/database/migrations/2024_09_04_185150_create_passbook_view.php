<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreatePassbookView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('DROP VIEW IF EXISTS passbook;');
        DB::statement('CREATE VIEW passbook AS
        SELECT
            CONCAT("EXPENSE_", expense.id) as pid,
            CONCAT("Expense - ", expense_type.expense_type) AS source,
            expense.credit_amount as credit,
            expense.debit_amount as debit,
            expense.payment_date as date,
            CONCAT(users.first_name, " ", users.last_name) as taken_by,
            expense.payment_mode,
            expense_supplier.id as user_id,
            expense_supplier.supplier_name as name
        FROM expense
        LEFT JOIN expense_type ON expense_type.id = expense.expense_type_id
        LEFT JOIN users ON expense.created_by = users.id
        LEFT JOIN expense_supplier ON expense.supplier_id = expense_supplier.id
        WHERE expense.deleted_at IS NULL

        UNION ALL
        SELECT
            CONCAT("SALARY_", salary_generate.for_month) as pid,
            CONCAT("Salary - ", salary_generate.for_month) AS source,
            0 as credit,
            salary_generate.net_total as debit,
            DATE_FORMAT(salary_generate.created_at, "%Y-%m-%d") as date,
            salary_generate.created_by as taken_by,
            "ONLINE",
            salary_generate.user_id as user_id,
            CONCAT(ui.first_name, " ", ui.last_name) as name
        FROM salary_generate
        LEFT JOIN users ui ON salary_generate.user_id = ui.id
        WHERE payment_status = "Paid";
    ');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('DROP VIEW IF EXISTS passbook;');
    }
}
