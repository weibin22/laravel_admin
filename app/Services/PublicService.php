<?php

namespace App\Services;

use App\Models\AdTypeModel;
use App\Models\BoxModel;
use App\Models\HuyiProductModel;
use App\Models\PassportModel;
use App\Models\PfpModel;
use App\Models\PhysicalGoodModel;
use App\Models\PictureModel;
use App\Models\PropModel;
use App\Models\ShopModel;
use App\Models\ShoppingModel;
use App\Models\ShopProjectModel;
use App\Models\UserModel;
use Illuminate\Database\Eloquent\Model;

class PublicService
{
    /**
     * @Notes:查询全部数字藏品
     * @Interface picture_info
     * @return array
     * @author: yxn
     * @Time: 2024/11/5   10:32
     */
    public function picture_info()
    {
        $picture_info = (new PictureModel())
            ->query()
            ->orderByDesc('id')
            ->get(['id', 'name as text'])
            ->toArray();
        return array_column($picture_info, null, "id");
    }

    /**
     * @Notes:全部道具
     * @Interface prop_info
     * @return array
     * @author: yxn
     * @Time: 2024/12/11   18:06
     */
    public function prop_info()
    {
        $prop_info = (new PropModel())
            ->query()
            ->orderByDesc('id')
            ->get(['id', 'name as text'])
            ->toArray();
        return array_column($prop_info, null, "id");
    }

    /**
     * @Notes:全部盲盒
     * @Interface box_info
     * @return array
     * @author: yxn
     * @Time: 2024/12/14   14:14
     */
    public function box_info()
    {
        $box_info = (new BoxModel())
            ->query()
            ->orderByDesc('id')
            ->get(['id', 'name as text'])
            ->toArray();
        return array_column($box_info, null, "id");
    }

    /**
     * @Notes:全部pfp
     * @Interface pfp_info
     * @return array
     * @author: yxn
     * @Time: 2024/12/14   14:15
     */
    public function pfp_info()
    {
        $pfp_info = (new PfpModel())
            ->query()
            ->orderByDesc('id')
            ->get(['id', 'name as text'])
            ->toArray();
        return array_column($pfp_info, null, "id");
    }

    /**
     * @Notes: 获取实物商品
     * @Interface goods_info
     * @param
     * @return void
     * @author cwb <weibin22@126.com>
     * @DateTime 2025-08-11
     */
    public function goods_info()
    {
        $goods_info = (new PhysicalGoodModel())
            ->query()
            ->where(['status' => PhysicalGoodModel::STATUS_ON])
            ->orderByDesc('id')
            ->get(['id', 'name as text'])
            ->toArray();
        return array_column($goods_info, null, "id");
    }
    public function passport_info()
    {
        $time = time();
        $passport_info = (new PassportModel())
            ->query()
            ->where(['status' => PassportModel::STATUS_ON])
            ->where('start_time', '<=', $time + 3600 * 5)
            ->where('end_time', '>=', $time)
            ->orderByDesc('id')
            ->get(['id', 'title as text'])
            ->toArray();
        return array_column($passport_info, null, "id");
    }

    public function virtual_info()
    {
        $time = time();
        $passport_info = (new HuyiProductModel())
            ->query()
            ->where(['status' => HuyiProductModel::STATUS_ON])
            ->orderByDesc('id')
            ->get(['id', 'name as text'])
            ->toArray();
        return array_column($passport_info, null, "id");
    }

    /**
     * @Notes:全部项目
     * @Interface project_info
     * @return array
     * @author: yxn
     * @Time: 2025/5/7   17:00
     */
    public function project_info()
    {
        $pfp_info = (new ShopProjectModel())
            ->query()
            ->orderByDesc('id')
            ->get(['id', 'name as text'])
            ->toArray();
        return array_column($pfp_info, null, "id");
    }

    /**
     * @Notes:官方商城
     * @Interface shopping_info
     * @return array
     * @author: yxn
     * @Time: 2025/5/7   17:01
     */
    public function shopping_info()
    {
        $pfp_info = (new ShoppingModel())
            ->query()
            ->orderByDesc('id')
            ->get(['id', 'name as text'])
            ->toArray();
        return array_column($pfp_info, null, "id");
    }

    /**
     * @Notes:格式化时间
     * @Interface format_time
     * @param $time
     * @return false|string
     * @author: yxn
     * @Time: 2024/11/5   10:35
     */
    public function format_time($time)
    {
        return date("Y-m-d H:i:s", $time);
    }

    /**
     * @Notes:用户信息
     * @Interface get_user_info
     * @param $user_id
     * @return string
     * @author: yxn
     * @Time: 2024/12/11   18:11
     */
    public function get_user_info($user_id)
    {
        $user_info = (new UserModel())
            ->query()
            ->where('user_id', $user_id)
            ->first();
        if (!empty($user_info)) {
            return "用户ID:<strong style='color:red'>" . $user_id . "</strong>;<br/>
用户手机号:<strong style='color:red'>" . $user_info->phone . "</strong>;<br/>
用户昵称:<strong style='color:red'>" . $user_info->nickname . "</strong>;<br/>
账号:<strong style='color:red'>".$user_info->account."</strong>;";
        }
        return "用户ID:<strong style='color:red'>" . $user_id . "</strong>;<br/>
用户手机号:<strong style='color:blue'>未找到</strong>;<br/>
用户昵称:<strong style='color:blue'>未找到</strong>;<br/>
账号:<strong style='color:blue'>未找到</strong>;";
    }

    /**
     * @Notes:获取店铺信息
     * @Interface shop_info
     * @return array
     * @author: yxn
     * @Time: 2025/3/1   18:05
     */
    public function shop_info()
    {
        $shop_info = (new ShopModel())
            ->query()
            ->orderByDesc('id')
            ->get(['id', 'name as text'])
            ->toArray();
        return array_column($shop_info, null, "id");
    }

    /**
     * @Notes:公告类型
     * @Interface ad_type_info
     * @return array
     * @author: yxn
     * @Time: 2025/5/7   10:43
     */
    public function ad_type_info()
    {
        $ad_type_lst = (new AdTypeModel())
            ->query()
            ->orderByDesc('id')
            ->get(['id', 'title'])
            ->toArray();
        return array_column($ad_type_lst, null, "id");
    }

}
