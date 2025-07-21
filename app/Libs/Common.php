<?php
// 我是十一
namespace App\Libs;   // ** 命名空间

use Illuminate\Support\Facades\Storage;   // 文件上传类

class Common {

	/**
     * 数组 *去除* 以某个字符串开头的键的值
    */
    function arr_key_unStart($arr, $str)
    {
        $new_arr = array_filter($arr, function ($key) use ($str) {
            return strpos($key, $str) > 0;
        }, ARRAY_FILTER_USE_KEY);
        return $new_arr;
    }


    /**
     * 一维内容拼接
     * $arr ： 原始数组
     * $pre :  前缀
    */
    function yi_join($arr, $pre)
    {
        if (empty($arr)) {
            return [];
        }
        $li = [];
        foreach ($arr as $k => $val) {
            $li[$k] = $pre.$val;
        }
        return $li;
    }

    /**
     * 二维内容拼接
     * $arr ： 原始数组
     * $field ： 修改字段
     * $field ： 新添加字段名
     * $pre :  前缀
    */
    function er_join($arr, $field, $field_add, $pre)
    {
        if (empty($arr)) {
            return [];
        }
        $li = $arr;
        foreach ($arr as $k => $val) {
            $li[$k][$field_add] = empty($arr[$k][$field]) ? '' : $pre.$arr[$k][$field];
        }
        return $li;
    }


    /**
     * 二维内容拼接222222
     * $arr ： 原始数组
     * $field ： 修改字段
     * $pre :  前缀
     * $j：for 初始循环值
    */
    function er_join2($arr, $field, $j=0, $pre="└─")
    {
        if (empty($arr)) {
            return [];
        }
        $li = $arr;
        foreach ($arr as $k => $val) {
            $b = "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
            $a = str_repeat($b, ($arr[$k]['level'] - $j));
            $li[$k][$field] = empty($arr[$k][$field]) ? '' : $a.$pre.$arr[$k][$field];
        }
        return $li;
    }


    /* 
	 * 递归排列数据
	 * $data   要递归的数组
	 * $pText   父级字段
	*/
	function digui_sort($data, $pid=0, $pText='p_id')
	{
	    // 创建一个静态数组保存数据
	    static $arr = [];
	    // 遍历数据
	    foreach ($data as $value) {
	        if ($value[$pText] == $pid) {
	            $arr[] = $value;
	            // 递归子数据
	            $this->digui_sort($data,$value['id']);
	        }
	    }
	    return $arr;
	}

	/**
	 * 模型树  一维转化多维
	*/
	public function getTree($list, $pid=0, $pName='p_id', $zName='cs')
    {
        $li = [];
        foreach ($list as $key => $val) {
            if($val[$pName] == $pid){
                $res = $val;
                $res[$zName] = $this->getTree($list, $val['id'], $pName, $zName);
                $li[] = $res;
            }
            
        }
        return $li;
    }

	/**
     * 验证文件是否合法
     * 
     * 参数
     * $file  文件
     * $path  模块目录   'lunbo'
     * $type  上传文件类型
     * $size  可上传最大大小  M
     * $fileName = date('Y_m_d').'/'.md5(time()) .mt_rand(0,9999)  
     *          插入文件名   每天一个文件夹,分开存储, 生成一个随机文件名
     *          若是空 则 插入原文件名
     */
    function Hi_upload($file, $path, $type='img', $size=5, $disk='public') {
        // 1.是否上传成功
        if (! $file->isValid()) {
           return "上传文件未实例化！";
        }

        // 判断获取文件类型
        switch ($type) {
            case 'img':
                $fileType = ['png', 'jpg', 'gif', 'jpeg'];
                break;

            case 'video':
                $fileType = ['mp4', 'flv', '3gp', 'rmvb', 'avi', 'wmv', 'mov'];
                break;

            case 'audio':
                $fileType = ['mp3', 'wma', 'flac'];
                break;
            
            case 'files':
                $fileType = ['doc','docx','xlsx','txt'];
                break;

            case 'all':
                $fileType = ['png', 'jpg', 'gif', 'jpeg','doc','docx','xlsx','txt'];
                break;

            // default:
            //     $fileType = ['doc','docx','xlsx','txt'];
            //     break;
        }

        // 2.是否符合文件类型 getClientOriginalExtension 获得文件后缀名
        $fileExtension = $file->getClientOriginalExtension();
        if(! in_array($fileExtension, $fileType)) {
            return "文件类型不合符！";
        }

        // 3.判断大小是否符合 2M
        $tmpFile = $file->getRealPath();
        if (filesize($tmpFile) >= ($size * 1024 * 1024)) {
            return "文件太大了";
        }

        // 4.是否是通过http请求表单提交的文件
        if (! is_uploaded_file($tmpFile)) {
            return "不是安全提交！！";
        }

        // 5.文件名
        $fileName = date('Ymd').'/'.date('Ymd_His_').mt_rand(0,9999) . '.'. $fileExtension;
        // $fileName = $file->getClientOriginalName();  // 显示原文件名
        
        $fileName = $path.'/'.$type.'/'.$fileName; // 拼接文件类型目录
        
        if (Storage::disk($disk)->put($fileName, file_get_contents($tmpFile)) ){
            return Storage::url($fileName);
        }
        return false;
    }

	

}