<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sanctuary_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->timestamps();
        });

        Schema::create('sanctuary_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('kind'); // trial, freebie, concierge
            $table->string('subject')->nullable();
            $table->string('name');
            $table->string('email')->nullable();
            $table->text('message')->nullable();
            $table->timestamps();
        });

        Schema::create('newsletter_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('email')->unique();
            $table->string('interest')->default('all');
            $table->timestamps();
        });

        Schema::create('sanctuary_orders', function (Blueprint $table) {
            $table->id();
            $table->json('items');
            $table->string('promo_code')->nullable();
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('discount')->default(0);
            $table->unsignedInteger('total');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sanctuary_orders');
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('sanctuary_inquiries');
        Schema::dropIfExists('sanctuary_bookings');
    }
};
