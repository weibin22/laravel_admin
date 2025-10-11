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
class FakeRankRefreshTemplate extends Action
{

    /**
     * Handle the action request.
     *
     * @return Response
     */
    public function handle()
    {
        $type = $this->getKey();
        $url = UrlsClass::$admin_refresh_handle;
        (new CurlClass())->curl($url, [
            "pwd" => "aCLeDC2i9pXv9p",
            "type" => "rank_del_refresh",
            "redis_type" => $type,
            "tiaoshi" => 'ys9qww8h'
        ]);
        return $this->response()->success('操作成功。')->refresh();
    }


}
