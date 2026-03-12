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
        Schema::create('pekerjaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->json('pekerjaan');
            $table->json('link_pekerjaan')->nullable();

            $table->enum('type', ['rutin', 'non_rutin', 'lainnya']);

            $table->enum('status', ['progress', 'not_yet', 'finish'])->default('not_yet');

            // Deadline System
            $table->enum('deadline_mode', ['manual', 'weekly', 'monthly', 'yearly'])->nullable();

            $table->date('deadline_date')->nullable(); // manual
            $table->unsignedTinyInteger('deadline_weekday')->nullable(); // weekly (0-6)
            $table->unsignedTinyInteger('deadline_day')->nullable(); // monthly (1-31)
            $table->unsignedTinyInteger('deadline_month')->nullable(); // yearly (1-12)
            $table->unsignedTinyInteger('deadline_year_day')->nullable(); // yearly (1-31)

            // Tutorial tetap ada
            $table->json('tutorial')->nullable();
            $table->json('link_tutorial')->nullable();

            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pekerjaans');
    }
};
