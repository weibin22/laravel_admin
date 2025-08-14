<?php
namespace App\Admin\Controllers;
use App\Models\InkVote;
use App\Models\PictureModel;
use App\Models\VoteModel;
use App\Models\VoteOptionModel;
use App\Services\PublicService;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Show;
use SebastianBergmann\Type\VoidType;

class VoteController extends BaseController
{
    protected $title = "投票";
    protected function grid()
    {
        return Grid::make(new VoteModel(), function (Grid $grid) {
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
            $grid->column('need_extra', '需要藏品')->display(function ($value) {
                return $value ? '是' : '否';
            });
            $grid->column('options', '投票选项')->display(function ($options) {
            // $options 是 hasMany 返回的数组
            $textList = collect($options)->pluck('option_text')->toArray();
            return implode(' | ', $textList); // 用 | 分隔显示
        });
            $grid->column('created_at', '创建时间');
            // ->display(function ($value) {
            //     return date('Y-m-d H:i:s', $value);
            // });

            $grid->filter(function (Grid\Filter $filter) {
                $filter->like('title', '投票标题');
            });
        });
    }

    // protected function detail($id)
    // {
    //     $vote = VoteModel::with('options')->findOrFail($id);
    //     return Show::make($id, $vote, function (Show $show) use($id){
    //         $show->field('id', 'ID');
    //         $show->field('title', '投票标题');
    //         $show->field('content', '正文');
    //         $show->field('images', '图片')->image();
    //         $show->field('is_multiple', '是否多选')->as(function ($value) {
    //             return $value ? '是' : '否';
    //         });
    //         $show->field('start_time', '开始时间')->as(function ($value) {
    //             return date('Y-m-d H:i:s', $value);
    //         });
    //         $show->field('end_time', '结束时间')->as(function ($value) {
    //             return date('Y-m-d H:i:s', $value);
    //         });
    //         $show->field('need_extra', '需要藏品')->as(function ($value) {
    //             return $value ? '是' : '否';
    //         });
    //         $show->field('extra_id', '藏品ID');
    //         $show->field('created_at', '创建时间');
    //         $show->field('updated_at', '更新时间');
    //         // 显示关联的投票选项
    //         // $show->relation('options', '投票选项', function ($model) {
    //         //     return Grid::make($model, function (Grid $grid) {
    //         //         $grid->column('id', '选项ID');
    //         //         $grid->column('option_text', '选项内容');
    //         //         $grid->column('content', '选项内容');
    //         //         $grid->column('vote_count', '投票数');
    //         //         $grid->disableActions();
    //         //         $grid->disableCreateButton();
    //         //     });
    //         // });
    //         // 手动加载 options 数据
    //     $show->relation('options', '投票选项', function ($model) use ($id) {
    //         return Grid::make(VoteOptionModel::where('vote_id', $id), function (Grid $grid) {
    //             $grid->column('id', '选项ID');
    //             $grid->column('option_text', '选项内容');
    //             $grid->column('vote_count', '投票数');
    //             $grid->disableActions();
    //             $grid->disableCreateButton();
    //         });
    //     });

    //     });
    // }

    protected function form()
    {
        return Form::make(new VoteModel(), function (Form $form) {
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
            $form->switch('need_extra', '需要藏品')->default(0);
            $form->select('extra_id', '藏品ID')->options($this->picturInfo());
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
        }); // 预加载 options 关联数据;
    }

    private function picturInfo()  {

         $picture_info = (new PictureModel())
            ->query()
            ->orderByDesc('id')
            ->get(['id', 'name as text'])
            ->toArray();
        return array_column($picture_info,"text","id");

    }
}
