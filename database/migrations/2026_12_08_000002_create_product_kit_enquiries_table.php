<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('productKit_enquiries')) {
            Schema::create('productKit_enquiries', function (Blueprint $table) {
                $table->increments('pk_enquiry_id');
                $table->integer('pk_enquiry_productKit_id')->index();
                $table->string('pk_enquiry_name', 120);
                $table->string('pk_enquiry_email', 160);
                $table->string('pk_enquiry_phone', 30)->nullable();
                $table->text('pk_enquiry_question');
                $table->text('pk_enquiry_answer')->nullable();
                $table->tinyInteger('pk_enquiry_status')->default(0);
                $table->string('pk_enquiry_createdAt', 50);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('productKit_enquiries');
    }
};
