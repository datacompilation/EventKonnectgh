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
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('level_id')->nullable()->after('id');
            $table->integer('completed_bookings_count')->default(0)->after('description');
            $table->integer('positive_reviews_count')->default(0)->after('completed_bookings_count');
            $table->decimal('average_rating', 3, 2)->default(0.00)->after('positive_reviews_count');
            $table->integer('on_time_percentage')->default(100)->after('average_rating');
            $table->integer('unresolved_complaints_count')->default(0)->after('on_time_percentage');
            $table->timestamp('last_response_at')->nullable()->after('unresolved_complaints_count');

            $table->foreign('level_id')
                ->references('id')
                ->on('service_provider_levels')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {}
};
