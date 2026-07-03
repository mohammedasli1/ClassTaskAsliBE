<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add computed salary fields to the employees table.
     * These are stored so reports can query them without re-calculation.
     */
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->decimal('monthly_tax_value', 15, 2)->default(0)->after('salary');
            $table->decimal('yearly_increasing_bonus', 15, 2)->default(0)->after('monthly_tax_value');
            $table->decimal('monthly_net_salary', 15, 2)->default(0)->after('yearly_increasing_bonus');
            $table->decimal('yearly_net_salary', 15, 2)->default(0)->after('monthly_net_salary');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn([
                'monthly_tax_value',
                'yearly_increasing_bonus',
                'monthly_net_salary',
                'yearly_net_salary',
            ]);
        });
    }
};
