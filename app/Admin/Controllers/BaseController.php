<?php

namespace App\Admin\Controllers;

use App\Models\UserModel;
use Dcat\Admin\Http\Controllers\AdminController;
use Illuminate\Database\Eloquent\Model;

class BaseController extends AdminController
{
    protected $title = "";

    public function __construct()
    {
    }

    /**
     * @Notes:筛选用户信息
     * @Interface filter_user
     * @param $filter
     * @author: yxn
     * @Time: 2025/5/8   13:41
     */
    public function filter_user($filter){
        $filter->where("phone", function ($query) {
            $mobile = $this->input;
            $user_id = (new UserModel())
                ->query()
                ->where("phone", "=", $mobile)
                ->value("user_id");
            $query->where('user_id', '=', $user_id);
        }, '用户手机号');
        $filter->where("account", function ($query) {
            $account = $this->input;
            $user_id = (new UserModel())
                ->query()
                ->where("account", "=", $account)
                ->value("user_id");
            $query->where('user_id', '=', $user_id);
        }, '账号');
    }

    /**
     * @Notes:订单号
     * @Interface generate_order_no
     * @param $type
     * @return string
     * @author: yxn
     * @Time: 2025/6/23   10:29
     */
    public function generate_order_no($type)
    {
        $user_id = rand(10000000, 99999999);
        return "42000" . $type . date("YmdHis") . str_shuffle($user_id);
    }
}
