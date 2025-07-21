<div style="display: flex;flex-direction: row">

    <div style="min-height: 1vh;width: 20%;padding-top: 10px;padding-bottom: 10px;display: flex;flex-direction: column;align-items: center;justify-content: center">
        <div style="font-size: 25px">
            {{$pay_success_number}}
        </div>
        <div style="padding-top: 20px">
            今日支付成功笔数
        </div>
    </div>
    <div style="min-height: 1vh;width: 20%;padding-top: 10px;padding-bottom: 10px;display: flex;flex-direction: column;align-items: center;justify-content: center">
        <div style="font-size: 25px">
            ¥:{{$pay_success_money}}元
        </div>
        <div style="padding-top: 20px">
            今日支付成功金额
        </div>
    </div>

    <div style="min-height: 1vh;width: 20%;padding-top: 10px;padding-bottom: 10px;display: flex;flex-direction: column;align-items: center;justify-content: center">
        <div style="font-size: 25px">
            {{$pay_wait_number}}
        </div>
        <div style="padding-top: 20px">
            今日待支付笔数
        </div>
    </div>
    <div style="min-height: 1vh;width: 20%;padding-top: 10px;padding-bottom: 10px;display: flex;flex-direction: column;align-items: center;justify-content: center">
        <div style="font-size: 25px">
            ¥:{{$pay_wait_money}}元
        </div>
        <div style="padding-top: 20px">
            今日待支付金额
        </div>
    </div>

</div>
