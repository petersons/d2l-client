<?php

declare(strict_types=1);

namespace Tests\Unit\ContentObject;

use InvalidArgumentException;
use Petersons\D2L\Enum\ContentObject\ActivityType;
use PHPUnit\Framework\TestCase;

final class ActivityTypeTest extends TestCase
{
    public function testMakingEveryDocumentedActivityType(): void
    {
        $documentedActivityTypes = [
            ActivityType::UNKNOWN_ACTIVITY,
            ActivityType::MODULE,
            ActivityType::FILE,
            ActivityType::LINK,
            ActivityType::DROPBOX,
            ActivityType::QUIZ,
            ActivityType::DISCUSSION_FORUM,
            ActivityType::DISCUSSION_TOPIC,
            ActivityType::LTI,
            ActivityType::CHAT,
            ActivityType::SCHEDULE,
            ActivityType::CHECKLIST,
            ActivityType::SELF_ASSESSMENT,
            ActivityType::SURVEY,
            ActivityType::ONLINE_ROOM,
            ActivityType::COURSE_LINK,
            ActivityType::SCORM_1_3,
            ActivityType::SCORM_1_3_ROOT,
            ActivityType::SCORM_1_2,
            ActivityType::SCORM_1_2_ROOT,
            ActivityType::SCORM,
            ActivityType::LOR,
            ActivityType::LOR_SCORM,
            ActivityType::LTI_ADVANTAGE,
            ActivityType::ORG_UNIT,
            ActivityType::ACTIVITY_INSTANCE,
        ];

        $this->assertSame([-1, 0, 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29], $documentedActivityTypes);

        foreach ($documentedActivityTypes as $documentedActivityType) {
            $this->assertSame($documentedActivityType, ActivityType::make($documentedActivityType)->getType());
        }
    }

    public function testMakingAnUnknownActivityTypeThrowsException(): void
    {
        $this->expectExceptionObject(new InvalidArgumentException('Unknown activity type 15'));

        ActivityType::make(15);
    }
}
