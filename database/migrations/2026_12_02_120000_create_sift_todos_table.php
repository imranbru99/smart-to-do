<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sift_todos', function (Blueprint $table) {
            $table->id();
            $table->string('task');
            $table->text('why_now')->nullable();
            $table->boolean('reversible')->default(false);
            $table->string('confidence');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sift_todos');
    }
};
