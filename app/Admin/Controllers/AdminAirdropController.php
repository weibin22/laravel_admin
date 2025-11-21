<?php

namespace App\Admin\Controllers;

use App\Admin\Actions\AdminAirdropTemplate;
use App\Admin\Actions\RedoAirdrop;
use App\Admin\Forms\AdminAirdropForm;
use App\Models\AdminAirdropModel;
use Dcat\Admin\Grid;
use Dcat\Admin\Widgets\Modal;

class AdminAirdropController extends BaseController
{
    protected $title = "空投";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        return Grid::make(new AdminAirdropModel(), function (Grid $grid){
            $grid->setActionClass(Grid\Displayers\Actions::class);
            $grid->column('id', 'ID');
            $grid->column('other_type', '空投商品类型');
            $grid->column('other_name', '空投名字');
            $grid->column('need_number', '需要空投数量');
            $grid->column('phone', '手机号');
            $grid->column('account', '空投账号');
            $grid->column("status", "空投状态")->display(function($val){
                return AdminAirdropModel::$statusMap[$val];
            });
            $grid->column("time", "空投时间")->display(function($val){
                if(empty($val))
                    return "";
                return date("Y-m-d H:i:s",$val);
            });
            $grid->column("created_at", "创建时间");
            $grid->column("fail_remark", "空投失败原因");
            $grid->model()->orderByDesc("id")->paginate(10);
            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            // 启用行操作
            // $grid->enableRowActions();
            $grid->disableCreateButton();
            $grid->disableDeleteButton();
            $grid->disableEditButton();
            $grid->disableQuickEditButton();
            $grid->disableViewButton();



            // 为失败的记录添加重新空投操作
            $grid->actions(function (Grid\Displayers\Actions $actions) {
                if ($actions->row->status == 2) { // 假设2是失败状态
                    $actions->append(new RedoAirdrop());
                }
            });

            $grid->filter(function (Grid\Filter $filter) {
                $filter->panel();
                $filter->equal("account","空投账号");
                $filter->equal("phone", "空投手机号");
                $filter->equal("other_type","空投商品类型");
                $filter->equal("good_name","空投商品名字");
                $filter->equal("status","状态")->select(AdminAirdropModel::$statusMap);
            });

            $grid->tools(function (Grid\Tools $tools) {
                $tools->append(Modal::make()
                    // 大号弹窗
                    ->lg()
                    // 弹窗标题
                    ->title('上传文件')
                    // 按钮
                    ->button('<button class="btn btn-primary"><i class="feather icon-upload"></i> 导入数据</button>')
                    // 弹窗内容
                    ->body(AdminAirdropForm::make()));
                // 下载导入模板
                $tools->append(AdminAirdropTemplate::make()->setKey('test_question'));
            });
        });
    }
}
