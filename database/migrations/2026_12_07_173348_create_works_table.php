<?php

use App\Enums\WorkStatus;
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
        Schema::create('works', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('period_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 150);
            $table->string('type', 30);
            $table->string('platform', 50);
            $table->string('url', 500);
            $table->date('published_at');
            $table->text('notes')->nullable();
            $table->string('status', 20)->default(WorkStatus::Approved->value)->index();
            $table->text('review_note')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'url']);
            $table->index(['student_id', 'published_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('works');
    }
};
