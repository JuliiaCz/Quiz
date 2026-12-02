<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('zagadka_markis', function (Blueprint $table) {
            $table->id();
            $table->string('obrazek');
            $table->string('odpowiedz');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zagadka_markis');
    }
};