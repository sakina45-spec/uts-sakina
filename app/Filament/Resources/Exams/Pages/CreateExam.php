<?php

namespace App\Filament\Resources\Exams\Pages;

use App\Filament\Resources\Exams\ExamResource;
use Filament\Resources\Pages\CreateRecord;

class CreateExam extends CreateRecord
{
    protected static string $resource = ExamResource::class;

    protected function afterCreate(): void
    {
        $questions = $this->data['questions'] ?? [];

        $examQuestions = [];

        foreach ($questions as $index => $questionId) {
            $examQuestions[$questionId] = [
                'question_order' => $index + 1,
            ];
        }

        $this->record->questions()->sync($examQuestions);
    }
}