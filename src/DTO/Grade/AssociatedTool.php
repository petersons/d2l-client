<?php

declare(strict_types=1);

namespace Petersons\D2L\DTO\Grade;

use Illuminate\Contracts\Support\Arrayable;

/**
 * @link https://docs.valence.desire2learn.com/res/grade.html#Grade.AssociatedTool
 */
final class AssociatedTool implements Arrayable
{
    public function __construct(
        private int $toolId,
        private int $toolItemId,
    ) {}

    public function getToolId(): int
    {
        return $this->toolId;
    }

    public function getToolItemId(): int
    {
        return $this->toolItemId;
    }

    public function toArray(): array
    {
        return [
            'ToolId' => $this->toolId,
            'ToolItemId' => $this->toolItemId,
        ];
    }
}
