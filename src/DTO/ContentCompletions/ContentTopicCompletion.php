<?php

declare(strict_types=1);

namespace Petersons\D2L\DTO\ContentCompletions;

use Carbon\CarbonImmutable;
use Petersons\D2L\Enum\ContentCompletions\CompletionType;

/**
 * The completion date is null when the user has not completed the topic.
 *
 * @link https://docs.valence.desire2learn.com/res/content.html#ContentCompletions.ContentTopicCompletion
 */
final readonly class ContentTopicCompletion
{
    public function __construct(
        public int $userId,
        public int $orgUnitId,
        public int $topicId,
        public CompletionType $completionType,
        public CarbonImmutable|null $completionDate,
    ) {}
}
