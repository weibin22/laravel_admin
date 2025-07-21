<?php

namespace App\Admin\Charts;

use Dcat\Admin\Admin;
use Dcat\Admin\Widgets\ApexCharts\Chart;
use Illuminate\Http\Request;

class MyBar extends Chart
{
    protected $id;
    protected $username;

    public function __construct($id = null, $username = null)
    {
        parent::__construct();

        $this->id = $id;
        $this->username = $username;
    }

    public function handle(Request $request)
    {
        print_r($request->all());die;
        $id = $request->get('id');
        $username = $request->get('username');

        $this->options([
            "chart"=>[
                "width"=>500,
                "type"=>"pie"
            ],
        ]);

        // 执行你的数据查询逻辑
        $data = [9, 2];
        $label = ['ID', 'USERNAME'];

        //option()方法也定义在Dcat\Admin\Widgets 类中，它负责为options属性，进行设置工作
        $this->option("series",$data);
        $this->option("labels",$label);
    }

    /**
     * 这里返回需要异步传递到 handler 方法的参数
     *
     * @return array
     */
    public function parameters(): array
    {
        return [
            'id'        => $this->id,
            'username' => $this->username,
        ];
    }

    /**
     * 这里覆写父类的方法，不再查询数据
     */
    protected function buildData()
    {
    }



    /* public function __construct($containerSelector = null, $options = [])
     {
         parent::__construct($containerSelector, $options);

         $this->setUpOptions();
     }

     protected function setUpOptions()
     {
         $this->options([
             "chart"=>[
                 "width"=>380,
                 "type"=>"pie"
             ],
         ]);

         // 执行你的数据查询逻辑
         $data = [44, 55, 13, 43, 22];
         $label = ['Team A', 'Team B', 'Team C', 'Team D', 'Team E'];
         //option()方法也定义在Dcat\Admin\Widgets 类中，它负责为options属性，进行设置工作
         $this->option("series",$data);
         $this->option("labels",$label);

     }*/
}
