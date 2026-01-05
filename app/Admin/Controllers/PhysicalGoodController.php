<?php

namespace App\Admin\Controllers;

use App\Models\PhysicalGoodModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;

class PhysicalGoodController extends BaseController
{
    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid()
    {
        return Grid::make(new PhysicalGoodModel(), function (Grid $grid) {
            $grid->column('id')->sortable();
            $grid->column('name')->editable();
            $grid->column('cover_image')->image("", 100, 100);
            $grid->column('description');
            $grid->column("status", "状态")->switch();
            // $grid->column("status", "状态")->select(PhysicalGoodModel::$statusMap);
            $grid->column('created_at');
            $grid->column('updated_at')->display(function ($val) {
                return date("Y-m-d H:i:s", $val);
            });
            $grid->disableDeleteButton();
            $grid->disableRowSelector();
            $grid->filter(function (Grid\Filter $filter) {
                $filter->equal('id');

            });
            $grid->model()->orderBy('id', 'desc');
        });
    }

    /**
     * Make a show builder.
     *
     * @param mixed $id
     *
     * @return Show
     */
    protected function detail($id)
    {
        return Show::make($id, new PhysicalGoodModel(), function (Show $show) {
            $show->field('id');
            $show->field('name');
            $show->field('cover_image');
            $show->field('description');
            $show->field('status');
            $show->field('created_at');
            $show->field('updated_at');
        });
    }

    /**
     * Make a form builder.
     *
     * @return Form
     */
    protected function form()
    {
        return Form::make(new PhysicalGoodModel(), function (Form $form) {
            $form->display('id');
            $form->text('name');
            $form->image('cover_image')->uniqueName()->autoUpload()->url('public_lst/upload_info')->maxSize(5000)->required();
            // $form->multipleImage('cover_image')->uniqueName()->autoUpload()->url('public_lst/upload_info')->maxSize(5000)->required()->sortable();
            $form->editor('description')->imageUrl('public_lst/upload_info')->required();
            $form->select('status', "状态")->options(PhysicalGoodModel::$statusMap)->default(PhysicalGoodModel::STATUS_ON)->required();
            (new PublicController())->public_form($form);
        });
    }
}
