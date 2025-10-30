<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('service_provider_levels', function (Blueprint $table) {
            $table->id(); // 0..5
            $table->string('name');
            $table->string('label')->nullable();      // e.g. "🟡 New Service Provider"
            $table->string('badge_icon')->nullable(); // emoji or css class
            $table->integer('min_completed_bookings')->default(0);
            $table->integer('min_positive_reviews')->default(0);
            $table->decimal('min_rating', 3, 2)->default(0);
            $table->decimal('min_on_time_pct', 5, 2)->default(0);
            $table->boolean('no_unresolved_complaints')->default(false);
            $table->integer('required_response_within_hours')->nullable();
            $table->json('privileges')->nullable();
            $table->integer('priority')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('service_provider_levels');
    }
};
