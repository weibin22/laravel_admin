<?php

namespace App\Admin\Controllers;

use App\Models\PictureUserLogModel;
use App\Models\PictureUserModel;
use App\Models\PropModel;
use App\Models\PropUserModel;
use App\Models\UserModel;
use App\Models\UserPassportModel;
use App\Models\UserTaskProgressModel;
use App\Services\CurlClass;
use App\Services\UrlsClass;
use Dcat\Admin\Grid;
use Dcat\Admin\Http\Controllers\AdminController;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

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

        //获取系统配置
        $system_config_str = Redis::get("system_config_info");
        //创世徽章优先购次数
        $badge_remaining = 0;
        $prop_id = 0;
        if ($system_config_str) {
            $system_config = json_decode(unserialize($system_config_str), true);
            $prop_id = $system_config['purchaes_prop_id'];
            $badge_config = json_decode($system_config['genesis_badge']);
            $badge_ids = array_column($badge_config, 'picture_id');
            $badge_count = PictureUserModel::where('status', '!=', 0)->whereIn('picture_id', $badge_ids)->select('picture_id', DB::raw('count(*) as num'))
                ->groupBy('picture_id')->get()->pluck('num', 'picture_id');
            $badge_used_count = DB::table('ink_badge_privilege_usage')->where('year_month', '=', date('Ym'))->select('picture_id', DB::raw('sum(used_count) as num'))
                ->groupBy('picture_id')->get()->pluck('num', 'picture_id');
            foreach ($badge_count as $picture_id => $count) {
                $badge_remaining += $count * (array_column($badge_config, 'monthly_limit', 'picture_id')[$picture_id] ?? 0) - ($badge_used_count[$picture_id] ?? 0);
            }
        }
        //通行证优先购次数
        $passport_remaining = 0;
        //总共
        $now = time();
        $passport_num = UserPassportModel::whereHas('passport', function ($query) use ($now) {
            $query->where('status', 1)
                ->where('start_time', '<=', $now)
                ->where('end_time', '>=', $now);
        })->sum('priority_monthly_purchase_limit');
        $passport_used = UserTaskProgressModel::where('task_type', '=', 4)->where('record_key', '=', date('Ym') . "M")->sum('progress');
        $passport_remaining = $passport_num - $passport_used;

        $prop_remaining = 0;
        if ($prop_id) {
            $prop_remaining = intval((new PropUserModel())
                ->query()
                ->where("prop_id", "=", $prop_id)
                ->sum('number'));
        }

        return view('admin.home.main', [
            "all_acount" => $all_acount,
            "real_acount"=> $real_acount,
            "card_status1" => $card_status1,
            "card_status0" => $card_status0,
            "today_acount" => $today_acount,
            "official_all_price" => $official_all_price,
            "official_day_price" => $official_day_price,
            "day_people_number" => $day_people_number['data']['bit_count']??0,
            "purchase_num" => $badge_remaining + $passport_remaining + $prop_remaining,
        ]);
    }

}
