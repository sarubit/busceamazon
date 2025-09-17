<?php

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
        Schema::create('team_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug', 191)->unique();
            $table->timestamps();
        });

        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('team_type_id');
            $table->boolean('active')->default(true);
            $table->string('name');
            $table->text('description');
            $table->string('email')->nullable();
            $table->string('lattes')->nullable();
            $table->string('researchgate')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('photo_path')->nullable();
            $table->timestamps();

            $table->foreign('team_type_id')->references('id')->on('team_types')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->dropForeign(['team_type_id']);
        });

        Schema::dropIfExists('teams');
        Schema::dropIfExists('team_types');
    }
};
