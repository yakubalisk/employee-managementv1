<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('emp_code')->unique();
            $table->integer('emp_id');
            $table->string('salutation')->nullable();
            $table->string('name');
            $table->enum('gender', ['MALE', 'FEMALE', 'OTHER']);
            $table->enum('category', ['OBC', 'SC', 'ST', 'GENERAL']);
            $table->text('education')->nullable();
            $table->string('mobile', 15)->nullable();
            $table->string('email')->nullable();
            $table->string('nic_email')->nullable();
            $table->date('date_of_appointment');
            $table->string('designation_at_appointment');
            $table->string('designation_at_present');
            $table->string('present_posting');
            $table->text('residential_address')->nullable();
            $table->date('date_of_birth');
            $table->date('date_of_retirement')->nullable();
            $table->string('home_town')->nullable();
            $table->enum('status', ['EXISTING', 'RETIRED', 'TRANSFERRED', 'TERMINATED']);
            $table->boolean('phd_holder')->default(false);
            $table->boolean('service_particulars_transferred')->default(false);
            $table->string('personal_file_no')->nullable();
            $table->string('pension_file_number')->nullable();
            $table->boolean('pwd')->default(false);
            $table->string('department_section_incharge')->nullable();
            $table->string('additional_section_incharge')->nullable();
            $table->string('office_landline_number')->nullable();
            $table->boolean('apar_hod')->default(false);
            $table->boolean('karmayogi_certificate_completed')->default(false);
            $table->string('photo')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('employees');
    }
};