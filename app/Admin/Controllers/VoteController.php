<?php

namespace App\Admin\Controllers;

use App\Models\PictureModel;
use App\Models\VoteModel;
use App\Models\VoteOptionModel;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Grid\Tools;
use Dcat\Admin\Widgets\Button;
use Dcat\Admin\Show;


class VoteController extends BaseController
{
    protected $title = "投票";
    protected function grid()
    {
        $picture_info = $this->picturInfo();
        return Grid::make(VoteModel::with('options'), function (Grid $grid) use ($picture_info) {
            $grid->model()->orderBy('id', 'desc');
            $grid->column('id', 'ID')->sortable();
            $grid->column('title', '投票标题');
            // $grid->column('is_multiple', '是否多选')->display(function ($value) {
            //     return $value ? '是' : '否';
            // });
            $grid->column('start_time', '开始时间')->display(function ($value) {
                return date('Y-m-d H:i:s', $value);
            });
            $grid->column('end_time', '结束时间')->display(function ($value) {
                return date('Y-m-d H:i:s', $value);
            });
            $grid->column('extra_id', '需持有藏品')->display(function ($value) use ($picture_info) {
                return empty($value) ? "不需要" : $picture_info[$value];
            });
            //     $grid->column('options', '投票选项')->display(function ($options) {
            //     // $options 是 hasMany 返回的数组
            //     $textList = collect($options)->pluck('option_text')->toArray();
            //     return implode(' | ', $textList); // 用 | 分隔显示
            // });

            $grid->column('options', '投票统计')->display(function ($options) { //闭包第一个参数就是 列的值
                if (!$options || count($options) == 0) return '暂无选项';

                // 找出最大票数，方便计算百分比
                $maxVotes = collect($options)->max('vote_count');

                $html = '<div style="width:100%;">';
                foreach ($options as $option) {
                    $text = htmlspecialchars($option['option_text']);
                    $votes = $option['vote_count'];
                    $percent = $maxVotes > 0 ? ($votes / $maxVotes) * 100 : 0;

                    $html .= '<div style="margin-bottom:4px;">';
                    $html .= "<div style='float:left;width:100px;'>{$text} ({$votes})</div>";
                    $html .= "<div style='display:inline-block;height:16px;background:#1890ff;width:{$percent}%;'></div>";
                    $html .= '<div style="clear:both;"></div>';
                    $html .= '</div>';
                }
                $html .= '</div>';

                return $html;
            });



            $grid->column('created_at', '创建时间');
            // ->display(function ($value) {
            //     return date('Y-m-d H:i:s', $value);
            // });

            $grid->filter(function (Grid\Filter $filter) {
                $filter->like('title', '投票标题');
            });

            // $grid->disableCreateButton();   //新建
            // $grid->disableActions();    //禁止操作
            $grid->disableRowSelector();    //禁止操作
            $grid->disableDeleteButton();   //删除
            // $grid->disableViewButton();     //查看
            $grid->disableEditButton();     //编辑
        });
    }

    protected function detail($id)
    {
        return Show::make($id, VoteModel::with('options'), function (Show $show) {
            // 禁止顶部编辑按钮
            $show->disableEditButton();

            // 禁止顶部删除按钮
            $show->disableDeleteButton();
            $show->field('id', 'ID');
            $show->field('title', '投票标题');
            $show->field('content', '正文');
            $show->field('images', '图片')->image();
            $show->field('start_time', '开始时间')->as(fn($v) => date('Y-m-d H:i:s', $v));
            $show->field('end_time', '结束时间')->as(fn($v) => date('Y-m-d H:i:s', $v));
            //
            $show->field('need_extra', '是否需要藏品')->bool();
            $show->field('allow_multi_vote', '是否一人多')->bool();
            $show->field('extra_id', '藏品ID')->using($this->picturInfo());   // 映射 id => 名称;

            // 这里用 Show\Relation 来渲染 hasMany 关联
            $show->relation('options', '投票选项', function ($model) {
                return new Grid(VoteOptionModel::where('vote_id', $model->id), function (Grid $grid) {
                    $grid->column('option_text', '选项内容');
                    $grid->column('image', '图片')->image('', 80, 80);
                    $grid->column('vote_count', '票数');
                    $grid->column('created_at', '创建时间');
                    //->display(fn($v) => date('Y-m-d H:i:s', $v))
                    $grid->disableActions();
                });
            });
        });
    }


    protected function form()
    {
        return Form::make(VoteModel::with('options'), function (Form $form) {
            $form->text('title', '投票标题')->required();
            $form->editor('content', "正文")->imageUrl('public_lst/upload_info')->imageDirectory("picture/story")->required();
            $form->multipleImage('images', '图片')->uniqueName()->autoUpload()->url('public_lst/upload_info')->required()->saveAsString();
            // $form->switch('is_multiple', '是否多选')->default(0);
            $form->hidden('is_multiple', '是否多选')->default(0);
            $form->datetime('start_time', '开始时间')->saving(function ($v) {
                    return strtotime($v);
                })->customFormat(function ($paths) {
                    return date("Y-m-d H:i:s", $paths);
                })->required();
            $form->datetime('end_time', '结束时间')->saving(function ($v) {
                    return strtotime($v);
                })->customFormat(function ($paths) {
                    return date("Y-m-d H:i:s", $paths);
                })->required();
            $form->switch('need_extra', '需要藏品')->default(0)->help("是否需要持有藏品才能投票");
            $form->switch('allow_multi_vote', '是否一人多票')->default(0)->help('在需要藏品项选中时，配置此项，此项激活表示用户最多可投持有藏品数量的票数');
            $form->select('extra_id', '藏品ID')->options($this->picturInfo())->default(0)->help('在需要藏品项选中时，配置此项有效');
            $form->hidden('created_at')->value(time());
            $form->hidden('updated_at')->value(time());

            // 嵌套投票选项表单
            $form->hasMany('options', '投票选项', function (Form\NestedForm $form) {
                $form->text('option_text', '选项内容')->required();
                $form->image('image', '图片')->uniqueName()->autoUpload()->url('public_lst/upload_info')->required();
                $form->hidden('created_at')->value(time());
            })->required();

            $form->saving(function (Form $form) {
                if ($form->isCreating()) {
                    $form->created_at = time();
                }
                $form->updated_at = time();
            });
        });
    }

    private function picturInfo()  {

         $picture_info = (new PictureModel())
            ->query()
            ->orderByDesc('id')
            ->get(['id', 'name as text'])
            ->toArray();

        $data = array_column($picture_info, "text", "id");
        //增加个任意藏品选项
        $data[0] = "任意藏品";
        return $data;

    }
}
