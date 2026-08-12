<?php

namespace App\Filament\Resources\Exams\Schemas;

use App\Models\Question;
use App\Models\Subject;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ExamForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Select::make('subject_id')
                    ->label('Pelajaran')
                    ->options(
                        fn () => Subject::query()
                            ->pluck('name', 'id')
                            ->toArray()
                    )
                    ->searchable()
                    ->required(),

                TextInput::make('name')
                    ->label('Nama Ujian')
                    ->placeholder('Contoh: Ujian Tengah Semester')
                    ->required()
                    ->maxLength(255),

                Textarea::make('description')
                    ->label('Deskripsi')
                    ->placeholder('Keterangan tentang ujian')
                    ->rows(3)
                    ->columnSpanFull(),

                TextInput::make('duration')
                    ->label('Durasi (Menit)')
                    ->numeric()
                    ->default(60)
                    ->minValue(1)
                    ->required(),

                DateTimePicker::make('start_time')
                    ->label('Waktu Mulai')
                    ->seconds(false)
                    ->required(),

                DateTimePicker::make('end_time')
                    ->label('Waktu Selesai')
                    ->seconds(false)
                    ->required(),

                Toggle::make('is_active')
                    ->label('Ujian Aktif')
                    ->default(false),

                Select::make('questions')
                    ->label('Soal Ujian')
                    ->multiple()
                    ->options(
                        fn () => Question::query()
                            ->orderBy('question_number')
                            ->get()
                            ->mapWithKeys(fn ($question) => [
                                $question->id =>
                                    'Soal ' . $question->question_number .
                                    ' - ' . \Illuminate\Support\Str::limit(
                                        $question->question,
                                        70
                                    ),
                            ])
                            ->toArray()
                    )
                    ->searchable()
                    ->preload()
                    ->required()
                    ->dehydrated(false)
                    ->columnSpanFull(),

            ]);
    }
}