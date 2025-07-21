@include('admin.layout.bone_header')
<style>
    .layui-card {
        border: 1px solid #f2f2f2;
        border-radius: 5px;
    }

    .icon {
        margin-right: 10px;
        color: #1aa094;
    }

    .icon-cray {
        color: #ffb800 !important;
    }

    .icon-blue {
        color: #1e9fff !important;
    }

    .icon-tip {
        color: #ff5722 !important;
    }

    .layuimini-qiuck-module {
        text-align: center;
        margin-top: 10px
    }

    .layuimini-qiuck-module a i {
        display: inline-block;
        width: 100%;
        height: 60px;
        line-height: 60px;
        text-align: center;
        border-radius: 2px;
        font-size: 30px;
        background-color: #F8F8F8;
        color: #333;
        transition: all .3s;
        -webkit-transition: all .3s;
    }

    .layuimini-qiuck-module a cite {
        position: relative;
        top: 2px;
        display: block;
        color: #666;
        text-overflow: ellipsis;
        overflow: hidden;
        white-space: nowrap;
        font-size: 14px;
    }

    .welcome-module {
        width: 100%;
    }

    .panel {
        background-color: #fff;
        border: 1px solid transparent;
        border-radius: 3px;
        -webkit-box-shadow: 0 1px 1px rgba(0, 0, 0, .05);
        box-shadow: 0 1px 1px rgba(0, 0, 0, .05)
    }

    .panel-body {
        padding: 10px
    }

    .panel-title {
        margin-top: 0;
        margin-bottom: 0;
        font-size: 12px;
        color: inherit
    }

    .label {
        display: inline;
        padding: .2em .6em .3em;
        font-size: 75%;
        font-weight: 700;
        line-height: 1;
        color: #fff;
        text-align: center;
        white-space: nowrap;
        vertical-align: baseline;
        border-radius: .25em;
        margin-top: .3em;
    }

    .layui-red {
        color: red
    }

    .main_btn > p {
        height: 40px;
    }

    .layui-bg-number {
        background-color: #F8F8F8;
    }

    .layuimini-notice:hover {
        background: #f6f6f6;
    }

    .layuimini-notice {
        padding: 7px 16px;
        clear: both;
        font-size: 12px !important;
        cursor: pointer;
        position: relative;
        transition: background 0.2s ease-in-out;
    }

    .layuimini-notice-title, .layuimini-notice-label {
        padding-right: 70px !important;
        text-overflow: ellipsis !important;
        overflow: hidden !important;
        white-space: nowrap !important;
    }

    .layuimini-notice-title {
        line-height: 28px;
        font-size: 14px;
    }

    .layuimini-notice-extra {
        position: absolute;
        top: 50%;
        margin-top: -8px;
        right: 16px;
        display: inline-block;
        height: 16px;
        color: #999;
    }

    .top-panel {
        border: 1px solid #dcebea;
        border-radius: 5px;
        text-align: center;
    }
</style>
<div class="layuimini-main">
    <div class="layui-row layui-col-space15">
        <div class="layui-col-md12">
            <div class="layui-row layui-col-space15">
                <div class="layui-col-md12">

                    <div class="layui-card">
                        <div class="layui-card-header"><i class="fa fa-warning icon"></i>总数据</div>
                        <div class="layui-card-body">
                            <div class="welcome-module">
                                <div class="layui-row layui-col-space12">

                                    {{--总人数--}}
                                    <div class="layui-col-xs2">
                                        <div class="panel layui-bg-number top-panel">
                                            <div class="panel-body">
                                                <div class="panel-title">
                                                    <h5>总注册人数</h5>
                                                </div>
                                                <div class="panel-content">
                                                    <h1 class="no-margins">{{$all_acount}}</h1>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{--今日注册人数--}}
                                    <div class="layui-col-xs2">
                                        <div class="panel layui-bg-number top-panel">
                                            <div class="panel-body">
                                                <div class="panel-title">
                                                    <h5>今日注册人数</h5>
                                                </div>
                                                <div class="panel-content">
                                                    <h1 class="no-margins">{{$today_acount}}</h1>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{--已实名人数--}}
                                    <div class="layui-col-xs2">
                                        <div class="panel layui-bg-number top-panel">
                                            <div class="panel-body">
                                                <div class="panel-title">
                                                    <h5>已实名人数</h5>
                                                </div>
                                                <div class="panel-content">
                                                    <h1 class="no-margins">{{$real_acount}}</h1>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{--支付2元，未开户人数--}}
                                    <div class="layui-col-xs2">
                                        <div class="panel layui-bg-number top-panel">
                                            <div class="panel-body">
                                                <div class="panel-title">
                                                    <h5>支付2元未开户</h5>
                                                </div>
                                                <div class="panel-content">
                                                    <h1 class="no-margins">{{$card_status1}}</h1>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{--未开户人数--}}
                                    <div class="layui-col-xs2">
                                        <div class="panel layui-bg-number top-panel">
                                            <div class="panel-body">
                                                <div class="panel-title">
                                                    <h5>未开户人数</h5>
                                                </div>
                                                <div class="panel-content">
                                                    <h1 class="no-margins">{{$card_status0}}</h1>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{--今日登录人数--}}
                                    <div class="layui-col-xs2">
                                        <div class="panel layui-bg-number top-panel">
                                            <div class="panel-body">
                                                <div class="panel-title">
                                                    <h5>当日登录人数</h5>
                                                </div>
                                                <div class="panel-content">
                                                    <h1 class="no-margins">{{$day_people_number}}</h1>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{--今日官方总交易额--}}
                                    <div class="layui-col-xs2">
                                        <div class="panel layui-bg-number top-panel">
                                            <div class="panel-body">
                                                <div class="panel-title">
                                                    <h5>今日官方交易额</h5>
                                                </div>
                                                <div class="panel-content">
                                                    <h1 class="no-margins">{{$official_day_price}}</h1>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{--官方总交易额--}}
                                    <div class="layui-col-xs2">
                                        <div class="panel layui-bg-number top-panel">
                                            <div class="panel-body">
                                                <div class="panel-title">
                                                    <h5>官方总交易额</h5>
                                                </div>
                                                <div class="panel-content">
                                                    <h1 class="no-margins">{{$official_all_price}}</h1>

                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    {{--二级总交易额
                                    <div class="layui-col-xs2">
                                        <div class="panel layui-bg-number top-panel">
                                            <div class="panel-body">
                                                <div class="panel-title">
                                                    <h5>今日注册人数</h5>
                                                </div>
                                                <div class="panel-content">
                                                    <h1 class="no-margins">{{$today_acount}}</h1>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{--今日求购交易额
                                    <div class="layui-col-xs2">
                                        <div class="panel layui-bg-number top-panel">
                                            <div class="panel-body">
                                                <div class="panel-title">
                                                    <h5>今日注册人数</h5>
                                                </div>
                                                <div class="panel-content">
                                                    <h1 class="no-margins">{{$today_acount}}</h1>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{--求购总交易额
                                    <div class="layui-col-xs2">
                                        <div class="panel layui-bg-number top-panel">
                                            <div class="panel-body">
                                                <div class="panel-title">
                                                    <h5>今日注册人数</h5>
                                                </div>
                                                <div class="panel-content">
                                                    <h1 class="no-margins">{{$today_acount}}</h1>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{--今日委托交易额
                                    <div class="layui-col-xs2">
                                        <div class="panel layui-bg-number top-panel">
                                            <div class="panel-body">
                                                <div class="panel-title">
                                                    <h5>今日注册人数</h5>
                                                </div>
                                                <div class="panel-content">
                                                    <h1 class="no-margins">{{$today_acount}}</h1>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{--委托总交易额
                                    <div class="layui-col-xs2">
                                        <div class="panel layui-bg-number top-panel">
                                            <div class="panel-body">
                                                <div class="panel-title">
                                                    <h5>今日注册人数</h5>
                                                </div>
                                                <div class="panel-content">
                                                    <h1 class="no-margins">{{$today_acount}}</h1>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{--今日抽签交易额
                                    <div class="layui-col-xs2">
                                        <div class="panel layui-bg-number top-panel">
                                            <div class="panel-body">
                                                <div class="panel-title">
                                                    <h5>今日注册人数</h5>
                                                </div>
                                                <div class="panel-content">
                                                    <h1 class="no-margins">{{$today_acount}}</h1>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{--抽签总交易额
                                    <div class="layui-col-xs2">
                                        <div class="panel layui-bg-number top-panel">
                                            <div class="panel-body">
                                                <div class="panel-title">
                                                    <h5>今日注册人数</h5>
                                                </div>
                                                <div class="panel-content">
                                                    <h1 class="no-margins">{{$today_acount}}</h1>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{--今日总交易额
                                    <div class="layui-col-xs2">
                                        <div class="panel layui-bg-number top-panel">
                                            <div class="panel-body">
                                                <div class="panel-title">
                                                    <h5>今日注册人数</h5>
                                                </div>
                                                <div class="panel-content">
                                                    <h1 class="no-margins">{{$today_acount}}</h1>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    {{--总交易额
                                    <div class="layui-col-xs2">
                                        <div class="panel layui-bg-number top-panel">
                                            <div class="panel-body">
                                                <div class="panel-title">
                                                    <h5>今日注册人数</h5>
                                                </div>
                                                <div class="panel-content">
                                                    <h1 class="no-margins">{{$today_acount}}</h1>

                                                </div>
                                            </div>
                                        </div>
                                    </div>--}}


                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>
</div>
<script>
    layui.use(['layer'], function () {
        var $ = layui.jquery,
            layer = layui.layer;
    });

</script>
@include('admin.layout.bone_footer')
