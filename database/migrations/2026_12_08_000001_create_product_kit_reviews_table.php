<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('productKit_reviews')) {
            Schema::create('productKit_reviews', function (Blueprint $table) {
                $table->increments('pk_review_id');
                $table->integer('pk_review_productKit_id')->index();
                $table->unsignedTinyInteger('pk_review_rating')->default(5);
                $table->string('pk_review_name', 120);
                $table->string('pk_review_email', 160)->nullable();
                $table->string('pk_review_title', 160)->nullable();
                $table->text('pk_review_text');
                $table->boolean('pk_review_verified')->default(false);
                $table->tinyInteger('pk_review_status')->default(0);
                $table->string('pk_review_createdAt', 50);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('productKit_reviews');
    }
};
