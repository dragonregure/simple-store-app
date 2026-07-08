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
        Schema::create('sale_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('sale_schedule_name')->nullable();
            $table->unsignedTinyInteger('discount_in_percent');
            $table->dateTime('start_at')->index();
            $table->dateTime('end_at')->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['start_at', 'end_at', 'deleted_at']);
            $table->index(['updated_at', 'deleted_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_schedules');
    }
};
