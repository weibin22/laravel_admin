<?php

namespace App\Admin\Controllers;

use App\Models\UserModel;
use App\Services\CurlClass;
use App\Services\UrlsClass;
use Dcat\Admin\Grid;
use Dcat\Admin\Http\Controllers\AdminController;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


class HomeController extends AdminController
{
    protected $title = "首页";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */


   public function xorEncrypt($data, $key) {
        $keyLen = strlen($key);
        $result = '';
        for ($i = 0, $j = 0; $i < strlen($data); ++$i, ++$j) {
            if ($j == $keyLen) $j = 0; // 循环使用密钥
            $result .= $data[$i] ^ $key[$j];
        }
        return $result;
    }

    public function xorDecrypt($encryptedData, $key) {
        return $this->xorEncrypt($encryptedData, $key); // 由于异或的对称性，解密就是再次使用相同的函数
    }

    protected function grid()
    {
        $day_time = strtotime(date("Y-m-d"));
        //注册总人数
        $all_acount = UserModel::count();
        //已实名人数
        $real_acount = (new UserModel())
            ->query()
            ->where("card_status", "=", 2)
            ->count();
        //已支付2元，未开户
        $card_status1 = (new UserModel())
            ->query()
            ->where("card_status", "=", 1)
            ->count();
        //未实名人数
        $card_status0 = bcsub($all_acount, bcadd($real_acount, $card_status1), 0);
        //今日注册人数
        $today_acount = (new UserModel())
            ->query()
            ->where("created_at", ">=", strtotime(date("Y-m-d")))
            ->count();
        //今日官方总交易额
        //官方总交易额
        $official_sql = "select
       sum(case when 1=1 then price else 0 end) as official_all_price,
       sum(case when created_at>=$day_time then price else 0 end) as official_day_price
        from ink_order where status=1";
        $official_old_info = DB::select($official_sql);
        $official_new_info = [];
        foreach ($official_old_info as $key => $val) {
            $value = (array)$val;
            $official_new_info[$key] = $value;
        }
        $official_all_price = $official_new_info[0]['official_all_price']?? 0;
        $official_day_price = $official_new_info[0]['official_day_price']?? 0;


        //今日登录用户数
        $url = UrlsClass::$admin_refresh_handle;
        $day_people_number =  (new CurlClass())->curl($url, [
            "bit_key" => "online_".date("Y-m-d"),
            "pwd" => "aCLeDC2i9pXv9p",
            "type" => 'bit_count',
            "tiaoshi" => 'ys9qww8h'
        ]);


        return view('admin.home.main', [
            "all_acount" => $all_acount,
            "real_acount"=> $real_acount,
            "card_status1" => $card_status1,
            "card_status0" => $card_status0,
            "today_acount" => $today_acount,
            "official_all_price" => $official_all_price,
            "official_day_price" => $official_day_price,
            "day_people_number" => $day_people_number['data']['bit_count']??0,
        ]);
    }

}
