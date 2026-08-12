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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();

            // Relasi ke mata pelajaran
            $table->foreignId('subject_id')
                ->constrained('subjects')
                ->cascadeOnDelete();

            // Nomor soal 1 - 150
            $table->unsignedInteger('question_number');

            // Pertanyaan
            $table->text('question');

            // Pilihan jawaban
            $table->text('option_a');
            $table->text('option_b');
            $table->text('option_c');
            $table->text('option_d');

            // Jawaban benar: A, B, C, atau D
            $table->string('correct_answer', 1);

            // Pembahasan soal
            $table->text('explanation')->nullable();

            // Bobot/nilai soal
            $table->unsignedInteger('points')->default(1);

            $table->timestamps();
            $table->softDeletes();

            // Nomor soal tidak boleh sama dalam satu pelajaran
            $table->unique(
                ['subject_id', 'question_number'],
                'questions_subject_number_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};