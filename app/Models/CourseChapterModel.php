<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * 课程-章节
 */
class CourseChapterModel extends Model
{
    use HasFactory;
    protected $table = 'course_chapter';
    const CREATED_AT = 'create_time';
    const UPDATED_AT = 'update_time';
    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }
    public function period(): HasMany
    {
        return $this->hasMany(CourseChapterPeriodModel::class, 'course_chapter_id', 'id')->where('deleted', 0);
    }
}
