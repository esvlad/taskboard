<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('reply_to_id')->nullable()->constrained('comments')->cascadeOnDelete();
            $table->morphs('commentable');
            $table->text('body');
            $table->boolean('is_edited')->default(false);
            $table->timestamps();
        });

        Schema::create('comment_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('comment_id')->constrained('comments')->cascadeOnDelete();
            $table->text('old_body');
            $table->text('new_body');
            $table->timestamp('changed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comment_histories');
        Schema::dropIfExists('comments');
    }
};
