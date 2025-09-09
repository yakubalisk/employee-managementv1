<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');
            $table->string('promotion_type');
            $table->string('from_designation');
            $table->string('to_designation');
            $table->date('promotion_date');
            $table->string('year');
            $table->decimal('score', 5, 2)->nullable();
            $table->text('reviewer_remarks')->nullable();
            $table->enum('performance_rating', ['Excellent', 'Very Good', 'Good', 'Average', 'Poor'])->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('promotions');
    }
};