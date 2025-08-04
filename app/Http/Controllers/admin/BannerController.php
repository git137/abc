<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\BannerModel;
use Illuminate\Http\JsonResponse;

class BannerController extends Controller
{
    public function addBanner(): JsonResponse
    {
        $image = request("image");
        if (!$image) {
            return $this->error("请上传图片");
        }
        $banner = new BannerModel();
        $banner->image = $image;
        $banner->sort = request("sort", 0);
        $banner->save();
        return $this->success($banner);
    }

    public function editBanner(): JsonResponse
    {
        $id = request("id");
        $banner = BannerModel::query()->where("deleted", 0)->find($id);
        if (!$banner) {
            return $this->error("数据不存在");
        }
        $image = request("image") ?? $banner->image;
        $banner->image = $image;
        $banner->sort = request("sort", 0);
        $banner->save();
        return $this->success($banner);
    }

    public function delBanner(): JsonResponse
    {
        $id = request("id");
        $banner = BannerModel::query()->where("deleted", 0)->find($id);
        if (!$banner) {
            return $this->error("数据不存在");
        }
        $banner->deleted = 1;
        $banner->save();
        return $this->success($banner);
    }

    public function listBanner(): JsonResponse
    {
        $banner = BannerModel::query()->where("deleted", 0)->orderBy("sort")->get();
        return $this->success($banner);
    }
}
