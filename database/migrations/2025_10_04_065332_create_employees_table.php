<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');           // Employee first name
            $table->string('last_name');            // Employee last name
            $table->unsignedBigInteger('company_id'); // Foreign key to companies table
            $table->string('email')->nullable();    // Optional email
            $table->string('phone')->nullable();    // Optional phone
            $table->string('document')->nullable(); 
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('company_id')
                  ->references('id')
                  ->on('companies')
                  ->onDelete('cascade'); // if company deleted, employees are deleted
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
