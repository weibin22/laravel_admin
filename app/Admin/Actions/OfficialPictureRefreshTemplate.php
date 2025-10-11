<?php

namespace App\Admin\Actions;

use App\Services\CurlClass;
use App\Services\UrlsClass;
use Dcat\Admin\Actions\Action;
use Dcat\Admin\Actions\Response;

/**
 * 下载导入模板
 * Class DownloadTemplate
 *
 * @package App\Admin\Actions
 */
class OfficialPictureRefreshTemplate extends Action
{
    /**
     * @return string
     */
    protected $title = '<button class="btn btn-danger">更新官方商城三图</button>';


    /**
     * Handle the action request.
     *
     * @return Response
     */
    public function handle()
    {
        $url = UrlsClass::$admin_refresh_handle;
        (new CurlClass())->curl($url, [
            "pwd" => "aCLeDC2i9pXv9p",
            "type" => 'official_picture',
            "tiaoshi" => 'ys9qww8h'
        ]);
        return $this->response()->success('操作成功。')->refresh();
    }

}
