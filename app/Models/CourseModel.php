<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * 课程
 */
class CourseModel extends Model
{
    use HasFactory;
    protected $table = 'course';
    const CREATED_AT = 'create_time';
    const UPDATED_AT = 'update_time';
    protected function serializeDate(DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function chapter(): HasMany
    {
        return $this->hasMany(CourseChapterModel::class, 'course_id', 'id')->where('deleted', 0);
    }
}
