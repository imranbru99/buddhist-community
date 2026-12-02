<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sangha_nights', function (Blueprint $table) {
            $table->id();
            $table->string('group_name');
            $table->date('sat_on')->nullable();
            $table->string('center_name');
            $table->string('teacher_name');
            $table->unsignedInteger('cushions')->default(0);
            $table->boolean('beginners')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sangha_nights');
    }
};
