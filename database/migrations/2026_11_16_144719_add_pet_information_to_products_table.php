<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('pet_type')->nullable();
            $table->unsignedInteger('min_age_months')->nullable();
            $table->unsignedInteger('max_age_months')->nullable();
            $table->string('size_description')->nullable();
            $table->text('composition')->nullable();
            $table->text('usage_instructions')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'pet_type',
                'min_age_months',
                'max_age_months',
                'size_description',
                'composition',
                'usage_instructions',
            ]);
        });
    }
};