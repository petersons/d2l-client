<?php

declare(strict_types=1);

namespace Petersons\D2L\Enum\ContentCompletions;

/**
 * Manual and Auto topics are required; None means the topic is exempt, or optional.
 *
 * @link https://docs.valence.desire2learn.com/res/content.html#term-CONTENT_COMPLETIONTYPE_T
 */
enum CompletionType: int
{
    case Manual = 1;
    case Auto = 2;
    case None = 3;
}
