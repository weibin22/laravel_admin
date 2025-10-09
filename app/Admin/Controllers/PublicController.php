<?php

namespace App\Admin\Controllers;

use App\Services\CurlClass;
use App\Services\PublicService;
use App\Services\UrlsClass;
use Dcat\Admin\Http\Controllers\AdminController;
use Dcat\Admin\Traits\HasUploadedFile;
use Illuminate\Http\Request;

class PublicController extends AdminController
{
    protected $title = "公共类";

    use HasUploadedFile;

    /**
     * @Notes:上传 图片
     * @Interface upload_info
     * @author: yxn
     * @Time: 2024/12/11   17:10
     */
    public function upload_info()
    {
        // 判断是否是删除文件请求
        if ($this->isDeleteRequest()) {
            // 删除文件并响应
            return $this->responseDeleted();
        }
        // 获取上传的文件
        $file = $_FILES;
        if (!empty($file['file']) && isset($file['file'])) {
            $tmp_name = $file['file']['tmp_name'];
        } else {
            $tmp_name = $file['_file_']['tmp_name'];
        }

        $path_name = uniqid() . ".jpg";
        $path = './image/' . $path_name;

        $image_url = UrlsClass::$admin_upload_image_url;
        if (move_uploaded_file($tmp_name, $path)) {
            // 目标服务器的URL地址
            $targetUrl = UrlsClass::$admin_upload_image_handle;
            $fileData = new \CURLFile($path);
            $postData = array(
                'file' => $fileData
            );
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $targetUrl);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $postData);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            $response = curl_exec($curl);
            if ($response === false) {

                if (!empty($file['file']) && isset($file['file'])) {
                    return json_encode(['location' => curl_error($curl)]);
                } else {
                    echo "文件上传失败：" . curl_error($curl);
                }


            } else {

                if (!empty($file['file']) && isset($file['file'])) {
                    return json_encode(['location' => $image_url . "admin/" . $path_name]);
                } else {
                    echo json_encode([
                        "data" => [
                            "id" => '/admin/' . $path_name,
                            "name" => $path_name,
                            "path" => $path_name,
                            "url" => '/admin/' . $path_name,
                        ],
                        "status" => true
                    ]);
                }


            }

        } else {
            if (!empty($file['file']) && isset($file['file'])) {
                echo "失败";
                die;
            } else {
                echo "失败";
                die;
            }

        }


    }

    /**
     * @Notes:查询奖品信息
     * @Interface good_other_info
     * @param Request $request
     * @return array
     * @author: yxn
     * @Time: 2024/11/5   10:42
     */
    public function good_other_info(Request $request)
    {
        $type = $request->get('q');

        $public_service = new PublicService();
        if ($type == 1) { //数字藏品
            $data = $public_service->picture_info();
        } elseif ($type == 2) { //道具
            $data = $public_service->prop_info();
        } elseif ($type == 3) {    //盲盒
            $data = $public_service->box_info();
        } elseif ($type == 4) {  //PFP
            $data = $public_service->pfp_info();
        }elseif ($type == 5) {  //项目
            $data = $public_service->project_info();
        }elseif ($type == 6) {  //商城
            $data = $public_service->shopping_info();
        } else {
            $data = [];
        }

        return $data;
    }


    /**
     * @Notes:form表单公共信息
     * @Interface public_form
     * @param Form $form
     * @author: yxn
     * @Time: 2024/11/5   10:46
     */
    public function public_form($form)
    {
        $form->disableResetButton();
        $form->disableViewButton();
        $form->disableDeleteButton();
        $form->footer(function ($footer) {
            // 去掉`重置`按钮
            $footer->disableReset();
            // 去掉`查看`checkbox
            $footer->disableViewCheck();
            // 去掉`继续编辑`checkbox
            $footer->disableEditingCheck();
            // 去掉`继续创建`checkbox
            $footer->disableCreatingCheck();
            // 设置`查看`默认选中
            $footer->defaultViewChecked();
            // 设置`继续创建`默认选中
            $footer->defaultCreatingChecked();
        });
    }

    /**
     * @Notes:后台支付服务器
     * @Interface admin_url_handle
     * @return array
     * @author: yxn
     * @Time: 2024/11/5   10:53
     */
    public function admin_url_handle()
    {
        $data = request()->all();

        $url = UrlsClass::$admin_refresh_handle;

        return (new CurlClass())->curl($url, [
            "id" => $data['id'],
            "pwd" => 'aCLeDC2i9pXv9p',
            "type" => $data['type'],
            "tiaoshi" => 'ys9qww8h',
            "other"=>json_encode($data)
        ]);
    }
}
