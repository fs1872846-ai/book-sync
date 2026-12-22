<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('external_id')->unique();
            $table->string('title');
            $table->json('author_name')->nullable();
            $table->unsignedSmallInteger('first_publish_year')->nullable();
            $table->timestamp('synced_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropUnique(['external_id']);
            $table->dropColumn([
                'external_id',
                'title',
                'author_name',
                'first_publish_year',
                'synced_at'
            ]);
        });
    }
};