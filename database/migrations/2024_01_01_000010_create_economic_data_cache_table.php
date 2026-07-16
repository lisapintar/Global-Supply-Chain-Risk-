<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('economic_data_cache', function (Blueprint $table) {
            $table->id();
            $table->string('country_code', 5);
            $table->string('indicator');
            $table->decimal('value', 20, 4)->nullable();
            $table->integer('year')->nullable();
            $table->timestamp('cached_at')->nullable();
            $table->timestamps();
        });

        Schema::create('comparison_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('country_code_1', 5);
            $table->string('country_code_2', 5);
            $table->timestamps();
        });

        Schema::create('risk_alerts', function (Blueprint $table) {
            $table->id();
            $table->string('country_code', 5);
            $table->string('alert_type');
            $table->text('message');
            $table->enum('severity', ['low', 'medium', 'high', 'critical'])->default('low');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('economic_data_cache');
        Schema::dropIfExists('comparison_history');
        Schema::dropIfExists('risk_alerts');
    }
};
