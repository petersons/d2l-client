<?php

declare(strict_types=1);

namespace Petersons\D2L\DTO\Grade;

use Illuminate\Contracts\Support\Arrayable;
use Petersons\D2L\DTO\RichText;
use Petersons\D2L\Enum\Grade\GradeType;

/**
 * Text grade objects have no max points, bonus, final grade calculation or grade scheme properties,
 * and only Numeric grade objects have CanExceedMaxPoints. Those getters return null when D2L
 * leaves the property out.
 *
 * @link https://docs.valence.desire2learn.com/res/grade.html#Grade.GradeObject
 */
final class GradeObject implements Arrayable
{
    public function __construct(
        private int $id,
        private string $name,
        private string $shortName,
        private GradeType $gradeType,
        private int|null $categoryId,
        private RichText $description,
        private float $weight,
        private AssociatedTool|null $associatedTool,
        private bool $isHidden,
        private float|null $maxPoints,
        private bool|null $canExceedMaxPoints,
        private bool|null $isBonus,
        private bool|null $excludeFromFinalGradeCalculation,
        private int|null $gradeSchemeId,
        private string|null $gradeSchemeUrl,
    ) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getShortName(): string
    {
        return $this->shortName;
    }

    public function getGradeType(): GradeType
    {
        return $this->gradeType;
    }

    /**
     * D2L sends 0 or null for a grade object without a grade category.
     */
    public function getCategoryId(): int|null
    {
        return $this->categoryId;
    }

    public function getDescription(): RichText
    {
        return $this->description;
    }

    public function getWeight(): float
    {
        return $this->weight;
    }

    public function getAssociatedTool(): AssociatedTool|null
    {
        return $this->associatedTool;
    }

    public function isHidden(): bool
    {
        return $this->isHidden;
    }

    public function getMaxPoints(): float|null
    {
        return $this->maxPoints;
    }

    public function canExceedMaxPoints(): bool|null
    {
        return $this->canExceedMaxPoints;
    }

    public function isBonus(): bool|null
    {
        return $this->isBonus;
    }

    public function excludeFromFinalGradeCalculation(): bool|null
    {
        return $this->excludeFromFinalGradeCalculation;
    }

    public function getGradeSchemeId(): int|null
    {
        return $this->gradeSchemeId;
    }

    public function getGradeSchemeUrl(): string|null
    {
        return $this->gradeSchemeUrl;
    }

    public function toArray(): array
    {
        return [
            'Id' => $this->id,
            'Name' => $this->name,
            'ShortName' => $this->shortName,
            'GradeType' => $this->gradeType->value,
            'CategoryId' => $this->categoryId,
            'Description' => $this->description->toArray(),
            'Weight' => $this->weight,
            'AssociatedTool' => $this->associatedTool?->toArray(),
            'IsHidden' => $this->isHidden,
            'MaxPoints' => $this->maxPoints,
            'CanExceedMaxPoints' => $this->canExceedMaxPoints,
            'IsBonus' => $this->isBonus,
            'ExcludeFromFinalGradeCalculation' => $this->excludeFromFinalGradeCalculation,
            'GradeSchemeId' => $this->gradeSchemeId,
            'GradeSchemeUrl' => $this->gradeSchemeUrl,
        ];
    }
}
