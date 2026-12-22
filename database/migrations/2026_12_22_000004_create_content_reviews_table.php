<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_reviews', function (Blueprint $table) {
            $table->id();
            $table->string('content_type', 40);
            $table->string('content_key', 191);
            $table->text('source_url');
            $table->date('reviewed_at');
            $table->date('review_due_at')->index();
            $table->text('notes')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['content_type', 'content_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_reviews');
    }
};
