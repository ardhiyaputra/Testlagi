<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('image')->nullable();
            $table->boolean('is_hidden')->default(false);

            // Tambahan
            $table->dateTime('event_date'); 
            $table->integer('quota');
            $table->integer('regular_quota')->default(0);
            $table->decimal('regular_price', 10, 2)->default(0);
            $table->integer('vip_quota')->default(0);
            $table->decimal('vip_price', 10, 2)->default(0);
            $table->string('payment_method')->default('Transfer Bank');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
