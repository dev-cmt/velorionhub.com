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
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('store_type', 50)->nullable()->default('Custom Ecommerce');
            $table->string('prefix', 10)->nullable(); // short prefix for the store
            $table->string('code', 30)->unique()->index(); // short unique code
            $table->string('phone', 30)->nullable();
            $table->string('email', 100)->nullable();
            $table->text('address')->nullable();
            $table->string('logo')->nullable();
            $table->string('base_url')->nullable();
            $table->string('owner_name', 100)->nullable(); // optional image logo
            $table->tinyInteger('status')->default(1)->comment('1=active,0=inactive')->index();
            $table->tinyInteger('is_main')->default(1)->comment('1=main,0=not main')->index();
            $table->unsignedBigInteger('theme_id')->nullable()->index();
            $table->string('sync_token', 80)->nullable()->unique();
            $table->string('synced_theme_version', 32)->nullable();
            $table->timestamp('last_synced_at')->nullable();
            $table->string('last_sync_status', 32)->nullable();
            $table->text('last_sync_message')->nullable();

            $table->json('fb_pixels')->nullable();
            $table->json('google_trackings')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};
