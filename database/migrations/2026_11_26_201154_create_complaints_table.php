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
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('grade')->nullable();
            $table->string('type');
            $table->text('details');
            $table->boolean('is_anonymous')->default(false);
            $table->string('status')->default('جديدة');
            $table->timestamps();
        });
    }

    //   Reverse the migrations.

    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
