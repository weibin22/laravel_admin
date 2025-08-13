<?php

namespace App\Admin\Forms;

use Dcat\EasyExcel\Excel;
use Dcat\Admin\Widgets\Form;
use Illuminate\Support\Facades\DB;

class VoteWhitelistForm extends Form
{
    /**
     * Handle the form request.
     *
     * @param array $input
     *
     * @return \Dcat\Admin\Http\JsonResponse
     */
    public function handle(array $input)
    {
        // 获取上传的文件路径
        $file_path = storage_path('app/public' . $input['import_file']);

        // 如果用的是maatwebsite/excel或者其他, 把读取数据这一步改改就好了
        // 读取excel文件
        $data = Excel::import($file_path)->toArray();

        $insert_data = [];
        $time = time();
        foreach($data['Sheet1'] as $key=>$val){
            if($key>2){
                $val['created_at']=$time;
                $insert_data[] = $val;
            }
        }

       DB::table("ink_vote_whitelist")->insert($insert_data);

        return $this->response()->success('ok')->refresh();
    }

    /**
     * Build a form here.
     */
    public function form()
    {
        // 禁用重置表单按钮
        $this->disableResetButton();

        // 文件上传
        $this->file('import_file', ' ')
            ->disk('public')
            ->accept('xls,xlsx')
            ->uniqueName()
            ->autoUpload()
            ->move('/import')
            ->help('支持xls,xlsx');
    }
}
