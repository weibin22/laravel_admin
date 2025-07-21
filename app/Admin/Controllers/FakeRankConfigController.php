<?php

namespace App\Admin\Controllers;


use App\Admin\Actions\FakeRankRefreshTemplate;
use App\Models\FakeRankConfigModel;
use App\Models\PictureModel;
use App\Models\ShopProjectModel;
use App\Models\UserModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Illuminate\Http\Request;

class FakeRankConfigController extends BaseController
{
    protected $title = "排行榜";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new FakeRankConfigModel(), function (Grid $grid) {
            $grid->column('id', 'ID');
            $grid->column('type', '类型')->display(function ($value) {
                return FakeRankConfigModel::$typeMap[$value];
            });
            $grid->column('fake_id', '关联ID');
            $grid->column('fake_number', '热度值')->editable();
            $grid->column('created_at', '创建时间');

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableViewButton();
            $grid->model()->orderByDesc("fake_number")->paginate(10);
            $grid->scrollbarX();
            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("type", "类型")->select(FakeRankConfigModel::$typeMap);
            });
            $grid->tools(function (Grid\Tools $tools) {
                // 下载导入模板
                $tools->append(FakeRankRefreshTemplate::make("<strong style='color:red;border: 1px solid red;padding: 5px;border-radius: 5px;'>删除魅首排行榜缓存数据</strong>")->setKey('user'));
                $tools->append(FakeRankRefreshTemplate::make("<strong style='color:blue;border: 1px solid red;padding: 5px;border-radius: 5px;'>删除臻品排行榜缓存数据</strong>")->setKey('picture'));
                $tools->append(FakeRankRefreshTemplate::make("<strong style='color:green;border: 1px solid red;padding: 5px;border-radius: 5px;'>删除潮项排行榜缓存数据</strong>")->setKey('project'));
            });
        });
    }


    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        return Form::make(new FakeRankConfigModel(), function (Form $form) {
            $form->select('type', "类型")
                ->options(FakeRankConfigModel::$typeMap)
                ->load('fake_id', '/fake_rank_config_lst/fake_rank_info')
                ->required();
            $form->select('fake_id', "关联ID");
            $form->number("fake_number", "热度值")->min(1)->max(999999999)->default(0)->required();
            $form->hidden("created_at", "创建时间")->value(time());

            (new PublicController())->public_form($form);
        });
    }

    public function fake_rank_info(Request $request)
    {
        $type = $request->get('q');
        $fake_picture_ids = (new FakeRankConfigModel())
            ->query()
            ->where('type', $type)
            ->pluck('fake_id');
        $fake_picture_ids = array_unique($fake_picture_ids->toArray());

        switch ($type) {
            case FakeRankConfigModel::TYPE_PICTURE:
                $info = (new PictureModel())
                    ->query()
                    ->whereNotIn("id", $fake_picture_ids)
                    ->orderByDesc("id")
                    ->get(['id', 'name as text'])
                    ->toArray();
                break;
            case FakeRankConfigModel::TYPE_USER:
                $info = (new UserModel())
                    ->query()
                    ->whereNotIn("user_id", $fake_picture_ids)
                    ->orderByDesc("id")
                    ->get(['id', 'nickname as text'])
                    ->toArray();
                break;
            case FakeRankConfigModel::TYPE_PROJECT:
                $info = (new ShopProjectModel())
                    ->query()
                    ->whereNotIn("id", $fake_picture_ids)
                    ->orderByDesc("id")
                    ->get(['id', 'name as text'])
                    ->toArray();
                break;
            default:
                return [];
                break;
        }

        foreach($info as $k => $v){
            $info[$k]['text'] .= "(".$v['id'].")";
        }
        return $info;
    }
}
