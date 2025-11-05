<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('creators', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('avatar')->nullable();
            $table->text('bio')->nullable();
            $table->boolean('is_featured')->default(false); // Untuk featured/favorite creators
            $table->integer('followers_count')->default(0);
            $table->timestamps();
        });

        // Pivot table untuk follow system
        Schema::create('creator_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('creator_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            
            $table->unique(['user_id', 'creator_id']); // Prevent duplicate follows
        });

        // Add creator_id to events table
        Schema::table('events', function (Blueprint $table) {
            $table->foreignId('creator_id')->nullable()->after('id')->constrained()->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropForeign(['creator_id']);
            $table->dropColumn('creator_id');
        });
        
        Schema::dropIfExists('creator_user');
        Schema::dropIfExists('creators');
    }
};