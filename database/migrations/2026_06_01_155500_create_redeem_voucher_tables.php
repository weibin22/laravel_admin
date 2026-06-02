<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRedeemVoucherTables extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('ink_redeem_voucher')) {
            Schema::create('ink_redeem_voucher', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('batch_no', 64)->default('')->comment('批量编号');
                $table->string('code', 32)->unique()->comment('兑换码');
                $table->string('title', 128)->default('')->comment('名称');
                $table->tinyInteger('status')->default(1)->comment('0禁用 1未领取 2已领取 3作废');
                $table->bigInteger('user_id')->default(0)->comment('领取用户ID');
                $table->timestamp('claimed_at')->nullable()->comment('领取时间');
                $table->timestamp('start_at')->nullable()->comment('开始时间');
                $table->timestamp('end_at')->nullable()->comment('结束时间');
                $table->text('remark')->nullable()->comment('备注');
                $table->timestamp('created_at')->nullable();
                $table->timestamp('updated_at')->nullable();
                $table->index('batch_no');
                $table->index('status');
                $table->index('user_id');
            });
        }

        if (!Schema::hasTable('ink_redeem_voucher_item')) {
            Schema::create('ink_redeem_voucher_item', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->bigInteger('voucher_id')->comment('兑换券ID');
                $table->tinyInteger('reward_type')->comment('1藏品 2道具 3盲盒 5积分');
                $table->bigInteger('reward_id')->default(0)->comment('奖励ID');
                $table->string('reward_name', 128)->default('')->comment('奖励名称');
                $table->string('reward_image', 255)->default('')->comment('奖励图片');
                $table->integer('reward_number')->default(1)->comment('奖励数量');
                $table->timestamp('created_at')->nullable();
                $table->timestamp('updated_at')->nullable();
                $table->index('voucher_id');
                $table->index(['reward_type', 'reward_id']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('ink_redeem_voucher_item');
        Schema::dropIfExists('ink_redeem_voucher');
    }
}
