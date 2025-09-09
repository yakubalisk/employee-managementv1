<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('financial_upgradations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->string('financial_upgradation_type');
            $table->date('dt_of_promotion_acp_macp');
            $table->date('dt_of_in_this_grade');
            $table->integer('no_of_financial_upgradation');
            $table->string('existing_scale');
            $table->string('upgraded_level')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('financial_upgradations');
    }
};