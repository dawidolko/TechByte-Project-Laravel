<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('CATEGORY_NAME', 50);
            $table->string('DESCRIPTION', 50)->nullable();;
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
