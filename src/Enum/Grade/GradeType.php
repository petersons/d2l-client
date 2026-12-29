<?php

declare(strict_types=1);

namespace Petersons\D2L\Enum\Grade;

/**
 * The GradeType of a grade object, which decides the properties D2L sends for it. Unlike
 * GradeObjectType, which is the numeric GRADEOBJ_T, D2L sends these as strings.
 *
 * @see GradeObjectType
 * @link https://docs.valence.desire2learn.com/res/grade.html#Grade.GradeObject
 */
enum GradeType: string
{
    case Numeric = 'Numeric';
    case PassFail = 'PassFail';
    case SelectBox = 'SelectBox';
    case Text = 'Text';
}
