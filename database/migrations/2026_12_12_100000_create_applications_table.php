<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('company');
            $table->string('role');
            $table->string('location')->nullable();
            $table->string('source')->nullable();
            $table->string('url', 500)->nullable();
            $table->string('salary_range')->nullable();
            $table->string('stage', 20)->default('wishlist')->index();
            $table->date('applied_at')->nullable();
            $table->date('next_follow_up_at')->nullable()->index();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
