<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ChangeRedeemVoucherUserIdToChar extends Migration
{
    public function up()
    {
        if (Schema::hasTable('ink_redeem_voucher')) {
            DB::statement("ALTER TABLE `ink_redeem_voucher` MODIFY `user_id` CHAR(32) NOT NULL DEFAULT '' COMMENT '领取用户ID'");
        }
    }

    public function down()
    {
        if (Schema::hasTable('ink_redeem_voucher')) {
            DB::statement("ALTER TABLE `ink_redeem_voucher` MODIFY `user_id` BIGINT NOT NULL DEFAULT 0 COMMENT '领取用户ID'");
        }
    }
}
