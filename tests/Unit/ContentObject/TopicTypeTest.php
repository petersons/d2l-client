<?php

declare(strict_types=1);

namespace Tests\Unit\ContentObject;

use InvalidArgumentException;
use Petersons\D2L\Enum\ContentObject\TopicType;
use PHPUnit\Framework\TestCase;

final class TopicTypeTest extends TestCase
{
    public function testMakingEveryKnownTopicType(): void
    {
        $knownTopicTypes = [
            TopicType::FILE,
            TopicType::LINK,
            TopicType::SCORM_2004,
            TopicType::SCORM_2004_ROOT,
            TopicType::SCORM_1_2,
            TopicType::SCORM_1_2_ROOT,
            TopicType::CONTENT_SERVICE_SCORM,
        ];

        $this->assertSame([1, 3, 5, 6, 7, 8, 11], $knownTopicTypes);

        foreach ($knownTopicTypes as $knownTopicType) {
            $this->assertSame($knownTopicType, TopicType::make($knownTopicType)->getType());
        }
    }

    public function testMakingAnUnknownTopicTypeThrowsException(): void
    {
        $this->expectExceptionObject(new InvalidArgumentException('Unknown topic type 2'));

        TopicType::make(2);
    }
}
