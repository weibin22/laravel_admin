<?php

namespace App\Admin\Controllers;

use App\Admin\Actions\VoteWhitelistTemplate;
use App\Admin\Forms\VoteWhitelistForm;
use App\Models\ShoppingModel;
use App\Models\ShoppingWhiteUserModel;
use App\Models\VoteWhitelistModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Modal;

class VoteWhitelistController extends BaseController
{
    protected $title = "白名单用户";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        $shopping_info = (new ShoppingModel())
            ->query()
            ->get(["id", "name"])
            ->toArray();
        $shopping_info = array_column($shopping_info, null, "id");
        return Grid::make(new VoteWhitelistModel(), function (Grid $grid)use ($shopping_info){
            $grid->column('id', 'ID');
            // $grid->column('shopping_id', '商品信息')->display(function($val)use ($shopping_info){
            //     if(!empty($shopping_info[$val]) && isset($shopping_info[$val])){
            //         return $shopping_info[$val]?$shopping_info[$val]['name']."(".$val.")":"";
            //     }
            //     return $val;
            // });
            $grid->column('vote_id','投票活动信息');
            $grid->column('account', '账号');
            $grid->column('created_at', '创建时间');


            $grid->model()->orderByDesc("id");

            //禁止行选择器
            $grid->disableCreateButton();
            $grid->disableViewButton();
            $grid->disableEditButton();

            $grid->tools(function (Grid\Tools $tools) {
                $tools->append(Modal::make()
                    // 大号弹窗
                    ->lg()
                    // 弹窗标题
                    ->title('上传文件')
                    // 按钮
                    ->button('<button class="btn btn-primary"><i class="feather icon-upload"></i> 导入数据</button>')
                    // 弹窗内容
                    ->body(VoteWhitelistForm::make()));
                // 下载导入模板
                $tools->append(VoteWhitelistTemplate::make()->setKey('test_question'));

            });

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("account","账号");
                // $filter->equal("shopping_id","商品信息")->select("shopping_lst/all_info");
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
        return Form::make(new ShoppingWhiteUserModel(), function (Form $form) {
            (new PublicController())->public_form($form);
        });
    }


}
