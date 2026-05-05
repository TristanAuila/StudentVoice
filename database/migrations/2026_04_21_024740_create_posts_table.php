<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('authentication');
            $table->string('media');
            $table->text('caption');
            $table->enum('tagline', ['senang','sedih','marah']);
            $table->string('tag_kategori');
            $table->integer('likes_count')->default(0);
            $table->integer('repost_count')->default(0);
            $table->string('tag_location');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};