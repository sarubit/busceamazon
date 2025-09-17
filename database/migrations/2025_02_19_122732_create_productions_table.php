<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('production_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug');
            $table->timestamps();
        });

        Schema::create('productions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_type_id')->constrained('production_types')->onDelete('cascade');
            $table->string('title');
            $table->string('slug');
            $table->string('link')->nullable();
            $table->text('abstract');
            $table->date('date');
            $table->timestamps();
        });

        Schema::create('authors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('lattes')->nullable();
            $table->timestamps();
        });

        Schema::create('production_has_authors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_id')->constrained('productions')->onDelete('cascade');
            $table->foreignId('author_id')->constrained('authors')->onDelete('cascade');
        });

        Schema::create('academic_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_id')->constrained('productions')->onDelete('cascade');
            $table->string('supervisor');
            $table->string('supervisor_lattes')->nullable();
            $table->string('co_supervisor')->nullable();
            $table->string('co_supervisor_lattes')->nullable();
            $table->timestamps();
        });

        Schema::create('conference_articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_id')->constrained('productions')->onDelete('cascade');
            $table->string('conference');
            $table->timestamps();
        });

        Schema::create('journal_articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_id')->constrained('productions')->onDelete('cascade');
            $table->string('journal');
            $table->string('issn');
            $table->timestamps();
        });

        Schema::create('software_patent_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_id')->constrained('productions')->onDelete('cascade');
            $table->string('registration_number');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('software_patent_registrations');
        Schema::dropIfExists('academic_documents');
        Schema::dropIfExists('conference_articles');
        Schema::dropIfExists('journal_articles');
        Schema::dropIfExists('production_has_authors');
        Schema::dropIfExists('productions');
        Schema::dropIfExists('production_types');
        Schema::dropIfExists('authors');
    }
};
