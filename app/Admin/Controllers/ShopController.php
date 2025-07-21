<?php

namespace App\Admin\Controllers;

use App\Models\ShopModel;
use App\Services\PublicService;
use Dcat\Admin\Admin;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Table;

class ShopController extends BaseController
{
    protected $title = "店铺";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new ShopModel(), function (Grid $grid){
            $grid->column('v3123', "操作")->display(function () {
                $string = "<button class='btn btn-info withdraw' data-id='" . $this->id . "'>提现列表</button>&nbsp;";

                return $string;
            });
            $grid->column('id', 'ID');
            $grid->column('user_id', '用户编号')->display(function ($user_id) {
                return (new PublicService())->get_user_info($user_id);
            });
            $grid->column('apply_id', '关联审核ID');
            $grid->column('s123', '提现信息')->expand(function(){
                $data[] = [
                  $this->withdraw_money,
                  $this->withdraw_freeze_money,
                  $this->withdraw_already_money,
                  $this->withdraw_free_money,
                ];
                return new Table(["可提现金额",'冻结金额','已提现金额','提现手续费金额'],$data);
            });
            $grid->column('name', '店铺名字');
            $grid->column('logo', '店铺LOGO图')->image("",100,100);
            $grid->column('desc', '店铺描述');
            $grid->column('phone', '店铺联系方式');
            $grid->column('username', '店铺姓名');
            $grid->column('fans_number', '粉丝量');
            $grid->column('sale_number', '店铺总销量（总换手）');
            $grid->column('status', '状态')->display(function($val){
                return ShopModel::$statusMap[$val];
            });
            $grid->column('is_freeze', '是否强制冻结')->select(ShopModel::$isFreezeMap);
            $grid->column('sort', '排序')->editable();
            $grid->column('picture_number', '数字藏品数量');
            $grid->column('consume_gas_number', '消耗gas总数量');
            $grid->column('trade_sale_number', '全部二级总销量');
            $grid->column('is_selected_status', '是否精选店铺')->select(ShopModel::$isSelectedStatusMap);
            $grid->column("created_at","创建时间");
            $grid->scrollbarX();
            $grid->model()->orderByDesc("id")->paginate(5);

            $this->script = <<<EOT
$('.withdraw').unbind('click').click(function() {
            var id = $(this).data('id');
           window.location.href = '/admin/shop_withdraw_lst?shop_id=' + id;
});

EOT;
            Admin::script($this->script);

            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableActions();
            $grid->disableCreateButton();

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->like("username","店主姓名");
                $filter->like("name","店铺名字");
                $filter->like("phone","店铺联系方式");
                $filter->equal("status","状态")->select(ShopModel::$statusMap);
                $filter->equal("is_freeze","是否强制冻结")->select(ShopModel::$isFreezeMap);
                $filter->equal("is_selected_status","是否精选")->select(ShopModel::$isSelectedStatusMap);
                $this->filter_user($filter);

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
        return Form::make(new ShopModel(), function (Form $form) {
            $form->text('sort',"排序")->required();
            $form->radio('is_freeze',"是否强制冻结")->options(ShopModel::$isFreezeMap);
            $form->radio('status',"状态")->options(ShopModel::$statusMap);
            $form->radio('is_selected_status',"是否精选")->options(ShopModel::$isSelectedStatusMap);

            (new PublicController())->public_form($form);
        });
    }

    /**
     * @Notes:显示的类型
     * @Interface synthesisType
     * @return array
     * @author: yxn
     * @Time: 2024/2/28   16:31
     */
    public function all_info(){
        $model = new ShopModel();
        return $model->query()
            ->orderByDesc("id")
            ->get(["id", "name as text"])
            ->toArray();
    }

}
