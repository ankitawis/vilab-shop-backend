<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('productkit_tax')) {
            Schema::create('productkit_tax', function (Blueprint $table) {
                $table->increments('productkit_tax_id');
                $table->string('productkit_tax_name', 255)->default('GST');
                $table->string('productkit_tax_percentage', 255)->default('9');
                $table->integer('productkit_tax_status')->default(0);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('productkit_tax');
    }
};
