<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Log;
use OSS\Core\OssException;
use OSS\Http\RequestCore_Exception;
use OSS\OssClient;

class OssService
{
    protected mixed $accessKeyId;
    protected mixed $accessKeySecret;
    protected mixed $endpoint;
    protected mixed $bucket;
    protected mixed $prefix;

    public function __construct()
    {
        $this->accessKeyId = config('services.alibabaCloud.accessKeyId');
        $this->accessKeySecret = config('services.alibabaCloud.accessKeySecret');
        $this->endpoint = config('services.alibabaCloud.ossEndpoint');
        $this->bucket = config('services.alibabaCloud.ossBucket');
        $this->prefix = date('Ymd') . '/';
    }

    /**
     * @throws Exception
     */
    public function upload($file, $fileName = null)
    {
        $ossClient = new OssClient(
            $this->accessKeyId,
            $this->accessKeySecret,
            $this->endpoint
        );

        $extension =$file->getClientOriginalExtension();
        $fileName =$fileName ?: uniqid() . '.' . $extension;
        $object =$this->prefix . $fileName;
        try {
            $url = $ossClient->uploadFile($this->bucket, $object, $file->getRealPath());
            return $url['oss-request-url'];
        } catch (OssException $e) {
            Log::error("OssException", [$e->getMessage()]);
            throw new Exception('上传失败，请联系管理员');
        } catch (RequestCore_Exception $e) {
            Log::error("RequestCore_Exception", [$e->getMessage()]);
            throw new Exception('上传失败，请联系管理员');
        }
    }
}
