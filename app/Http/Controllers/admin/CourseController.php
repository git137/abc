<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\CourseChapterModel;
use App\Models\CourseChapterPeriodModel;
use App\Models\CourseModel;
use Illuminate\Http\JsonResponse;

class CourseController extends Controller
{
    /*******************课程**********************/
    public function addCourse(): JsonResponse
    {
        $name = request('name');
        if (empty($name)) {
            return $this->error('请输入课程名称');
        }
        $image = request('image');
        if (empty($image)) {
            return $this->error('请上传课程宣传图片');
        }
        $price = request('price');
        if (empty($price)) {
            return $this->error('请输入课程价格');
        }
        $desc = request('desc');
        $sort = request('sort');
        $model = new CourseModel();
        $model->name = $name;
        $model->desc = $desc;
        $model->image = $image;
        $model->sort = $sort;
        $model->price = $price;
        $model->save();
        return $this->success($model);
    }

    public function editCourse(): JsonResponse
    {
        $id = request('id');
        if (empty($id)) {
            return $this->error('请选择要修改的课程');
        }
        $model = CourseModel::query()->find($id);
        if (!$model) {
            return $this->error('课程不存在');
        }
        $name = request('name');
        if (empty($name)) {
            return $this->error('请输入课程名称');
        }
        $image = request('image');
        if (empty($image)) {
            return $this->error('请上传课程宣传图片');
        }
        $price = request('price');
        if (empty($price)) {
            return $this->error('请输入课程价格');
        }
        $desc = request('desc');
        $sort = request('sort');
        $model->name = $name;
        $model->desc = $desc;
        $model->image = $image;
        $model->sort = $sort;
        $model->price = $price;
        $model->save();
        return $this->success($model);
    }

    public function delCourse(): JsonResponse
    {
        $id = request('id');
        $model = CourseModel::query()->find($id);
        if (!$model) {
            return $this->error('课程不存在');
        }
        $model->deleted = 1;
        $model->save();
        return $this->success();
    }

    public function listCourse(): JsonResponse
    {
        $page = request('page', 1);
        $pageSize = request('pageSize', 10);
        $data = CourseModel::query()->with(['chapter.period'])
            ->where('deleted', 0)
            ->orderBy('sort')
            ->paginate($pageSize, ['*'], 'page', $page);
        return $this->successPage($data->total(), $data->items());
    }

    /*****************课程-章节*********************/
    public function addCourseChapter(): JsonResponse
    {
        $course_id = request('course_id');
        $courseModel = CourseModel::query()->where('id', $course_id)->first();
        if (!$courseModel) {
            return $this->error("课程不存在");
        }
        $name = request('name');
        $courseChapterModel = new CourseChapterModel();
        $courseChapterModel->course_id = $course_id;
        $courseChapterModel->name = $name;
        $courseChapterModel->save();
        return $this->success($courseChapterModel);
    }

    public function editCourseChapter(): JsonResponse
    {
        $id = request('id');
        $courseChapterModel = CourseChapterModel::query()->where('id', $id)->first();
        if (!$courseChapterModel) {
            return $this->error("课程-章节不存在");
        }
        $name = request('name');
        $courseChapterModel->name = $name;
        $courseChapterModel->save();
        return $this->success($courseChapterModel);
    }

    public function delCourseChapter(): JsonResponse
    {
        $id = request('id');
        $courseChapterModel = CourseChapterModel::query()->where('id', $id)->first();
        if (!$courseChapterModel) {
            return $this->error("课程-章节不存在");
        }
        $courseChapterModel->deleted = 1;
        $courseChapterModel->save();
        return $this->success($courseChapterModel);
    }


    /*****************课程-章节-课时*********************/
    public function addCourseChapterPeriod(): JsonResponse
    {
        $course_chapter_id = request('course_chapter_id');
        $courseChapterModel = CourseChapterModel::query()->where('id', $course_chapter_id)->where('deleted', 0)->first();
        if (!$courseChapterModel) {
            return $this->error("课程-章节不存在");
        }
        $name = request('name');
        if (!$name) {
            return $this->error("请输入课时名称");
        }
        $video_id = request('video_id');
        if (!$video_id) {
            return $this->error("请上传课时视频");
        }
        $courseChapterPeriodModel = new CourseChapterPeriodModel();
        $courseChapterPeriodModel->course_chapter_id = $course_chapter_id;
        $courseChapterPeriodModel->name = $name;
        $courseChapterPeriodModel->video_id = $video_id;
        $courseChapterPeriodModel->save();
        return $this->success($courseChapterPeriodModel);
    }

    public function editCourseChapterPeriod(): JsonResponse
    {
        $id = request('id');
        $courseChapterPeriodModel = CourseChapterPeriodModel::query()->where('deleted', 0)->find($id);
        if (!$courseChapterPeriodModel) {
            return $this->error("课时不存在");
        }
        $name = request('name');
        if (!$name) {
            return $this->error("请输入课时名称");
        }
        $video_id = request('video_id');
        if (!$video_id) {
            return $this->error("请上传课时视频");
        }
        $courseChapterPeriodModel->name = $name;
        $courseChapterPeriodModel->video_id = $video_id;
        $courseChapterPeriodModel->save();
        return $this->success($courseChapterPeriodModel);
    }

    public function delCourseChapterPeriod(): JsonResponse
    {
        $id = request('id');
        $courseChapterPeriodModel = CourseChapterPeriodModel::query()->where('deleted', 0)->find($id);
        if (!$courseChapterPeriodModel) {
            return $this->error("课时不存在");
        }
        $courseChapterPeriodModel->deleted = 1;
        $courseChapterPeriodModel->save();
        return $this->success($courseChapterPeriodModel);
    }
}
