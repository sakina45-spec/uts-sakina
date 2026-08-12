<?php

namespace App\Filament\Resources\Questions\Schemas;

use App\Models\Subject;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class QuestionForm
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

                TextInput::make('question_number')
                    ->label('Nomor Soal')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(150)
                    ->required()
                    ->helperText('Masukkan nomor soal 1 sampai 150.'),

                Textarea::make('question')
                    ->label('Pertanyaan')
                    ->required()
                    ->rows(5)
                    ->columnSpanFull(),

                Textarea::make('option_a')
                    ->label('Pilihan A')
                    ->required()
                    ->rows(3),

                Textarea::make('option_b')
                    ->label('Pilihan B')
                    ->required()
                    ->rows(3),

                Textarea::make('option_c')
                    ->label('Pilihan C')
                    ->required()
                    ->rows(3),

                Textarea::make('option_d')
                    ->label('Pilihan D')
                    ->required()
                    ->rows(3),

                Select::make('correct_answer')
                    ->label('Jawaban Benar')
                    ->options([
                        'A' => 'A',
                        'B' => 'B',
                        'C' => 'C',
                        'D' => 'D',
                    ])
                    ->required(),

                Textarea::make('explanation')
                    ->label('Pembahasan')
                    ->rows(4)
                    ->columnSpanFull(),

                TextInput::make('points')
                    ->label('Nilai Soal')
                    ->numeric()
                    ->default(1)
                    ->minValue(1)
                    ->required(),

            ]);
    }
}