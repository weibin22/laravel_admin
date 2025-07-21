<?php

namespace App\Admin\Controllers;

use App\Models\RegisterGoodModel;
use App\Services\PublicService;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;

class RegisterGoodController extends BaseController
{
    protected $title = "注册实名获得奖品";

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {

        $public_service = new PublicService();
        $picture_info = $public_service->picture_info();
        $prop_info = $public_service->prop_info();
        $box_info = $public_service->box_info();
        return Grid::make(new RegisterGoodModel(), function (Grid $grid)use ($picture_info,$prop_info,$box_info){
            $grid->column('id', 'ID');
            $grid->column('other_id', '奖品ID');
            $grid->column('other_type', '奖品类型')->display(function ($val) {
                return RegisterGoodModel::$otherTypeMap[$val];
            });
            $grid->column('v1', '奖品名字')->display(function ($val)use ($picture_info,$prop_info,$box_info) {
                if($this->other_type==RegisterGoodModel::OTHER_TYPE_PICTURE){
                    return $picture_info[$this->other_id]?$picture_info[$this->other_id]['text']:"未知";
                }elseif($this->other_type==RegisterGoodModel::OTHER_TYPE_PROP){
                    return $prop_info[$this->other_id]?$prop_info[$this->other_id]['text']:"未知";
                }elseif($this->other_type==RegisterGoodModel::OTHER_TYPE_BOX){
                    return $box_info[$this->other_id]?$box_info[$this->other_id]['text']:"未知";
                }else{
                    return "未知";
                }
            });
            $grid->column('other_number', '获得数量')->editable();
            $grid->column('start_time', '开始时间')->display(function ($val)  {
                return date('Y-m-d H:i:s', $val);
            });
            $grid->column('end_time', '结束时间')->display(function ($val)  {
                return date('Y-m-d H:i:s', $val);
            });

            $grid->column('status', '状态')->radio(RegisterGoodModel::$statusMap);

            $grid->scrollbarX();
            //禁止行选择器
            $grid->disableRowSelector();
            $grid->disableCreateButton();
            $grid->disableViewButton();
            $grid->disableDeleteButton();
            $grid->disableFilter();


        });
    }


    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        return Form::make(new RegisterGoodModel(), function (Form $form) {
            $form->select('other_type', "商品类型")
                ->options(RegisterGoodModel::$otherTypeMap)
                ->load("other_id","public_lst/good_other_info")
                ->required();
            $form->select('other_id', "商品ID")->required();
            $form->number('other_number', "数量")->default(0)->required();
            $form->radio('status', "状态")->options(RegisterGoodModel::$statusMap)->default(RegisterGoodModel::STATUS_YES)->required();
            $form->datetime("start_time", "开始时间")->saving(function ($v) {
                return strtotime($v);
            })->customFormat(function ($paths) {
                return date("Y-m-d H:i:s", $paths);
            })->required();
            $form->datetime("end_time", "结束时间")->saving(function ($v) {
                return strtotime($v);
            })->customFormat(function ($paths) {
                return date("Y-m-d H:i:s", $paths);
            })->required();

            (new PublicController())->public_form($form);
        });
    }

}
