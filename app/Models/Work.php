<?php

namespace App\Models;

use App\Enums\WorkStatus;
use App\Enums\WorkType;
use Database\Factories\WorkFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $student_id
 * @property int $period_id
 * @property string $title
 * @property WorkType $type
 * @property string $platform
 * @property string $url
 * @property Carbon|null $published_at
 * @property string|null $notes
 * @property WorkStatus $status
 * @property string|null $review_note
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Student $student
 * @property-read Period|null $period
 */
#[Fillable(['student_id', 'period_id', 'title', 'type', 'platform', 'url', 'published_at', 'notes', 'status', 'review_note'])]
class Work extends Model
{
    /** @use HasFactory<WorkFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => WorkType::class,
            'status' => WorkStatus::class,
            'published_at' => 'date',
        ];
    }

    /**
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * @return BelongsTo<Period, $this>
     */
    public function period(): BelongsTo
    {
        return $this->belongsTo(Period::class);
    }
}
