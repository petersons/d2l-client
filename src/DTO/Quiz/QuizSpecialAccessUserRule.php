<?php

declare(strict_types=1);

namespace Petersons\D2L\DTO\Quiz;

/**
 * @link https://docs.valence.desire2learn.com/res/quiz.html#Quiz.SpecialAccessUserData
 */
final readonly class QuizSpecialAccessUserRule
{
    public function __construct(
        public int $userId,
        public QuizSpecialAccessRule $specialAccess,
    ) {}
}
