<?php

namespace App\Services;

class TypingScoreCalculator
{
    /**
     * @return array{characters_typed: int, errors: int, accuracy: float, wpm: float, passed: bool}
     */
    public function calculate(
        string $target,
        string $typed,
        int $durationSeconds,
        float $minimumAccuracy,
        float $minimumWpm,
    ): array {
        $targetCharacters = preg_split('/\X/u', $target) ?: [];
        $typedCharacters = preg_split('/\X/u', $typed) ?: [];
        $correctCharacters = 0;
        $errors = 0;

        foreach ($typedCharacters as $index => $character) {
            if (($targetCharacters[$index] ?? null) === $character) {
                $correctCharacters++;

                continue;
            }

            $errors++;
        }

        $charactersTyped = count($typedCharacters);
        $accuracy = $charactersTyped === 0
            ? 0.0
            : round(($correctCharacters / $charactersTyped) * 100, 2);
        $wpm = $durationSeconds < 1
            ? 0.0
            : round(($charactersTyped / 5) / ($durationSeconds / 60), 2);

        return [
            'characters_typed' => $charactersTyped,
            'errors' => $errors,
            'accuracy' => $accuracy,
            'wpm' => $wpm,
            'passed' => (
                $charactersTyped >= count($targetCharacters)
                && $errors === 0
                && $accuracy >= $minimumAccuracy
                && $wpm >= $minimumWpm
            ),
        ];
    }
}
