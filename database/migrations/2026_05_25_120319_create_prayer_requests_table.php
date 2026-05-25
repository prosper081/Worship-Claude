<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    if (! Schema::hasTable('prayer_requests')) {
        Schema::create('prayer_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('Anonymous');
            $table->string('contact')->nullable();
            $table->text('prayer_request');
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
        });
    }
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prayer_requests');
    }
};
