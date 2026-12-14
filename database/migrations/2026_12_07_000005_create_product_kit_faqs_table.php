<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('productKit_faqs')) {
            Schema::create('productKit_faqs', function (Blueprint $table) {
                $table->increments('prodKit_faqs_id');
                $table->integer('prodKit_faq_productKit_id');
                $table->text('prodKit_faqs_title')->nullable();
                $table->text('prodKit_faqs_ques');
                $table->text('prodKit_faqs_answer');
                $table->integer('prodKit_faqs_status');
                $table->string('prodKit_faqs_createdAt', 50);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('productKit_faqs');
    }
};
