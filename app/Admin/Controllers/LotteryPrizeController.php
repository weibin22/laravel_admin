<?php

namespace App\Admin\Controllers;

use App\Models\LotteryPrizeModel;
use Illuminate\Http\Request;

class LotteryPrizeController extends AdminController
{
    public function updateField(Request $request)
    {
        $id = $request->input('id');
        $name = $request->input('name');
        $value = $request->input('value');

        if (!in_array($name, ['stock', 'sort', 'status'])) {
            return response()->json(['status' => false, 'message' => '非法字段']);
        }

        $prize = LotteryPrizeModel::findOrFail($id);
        $prize->{$name} = $value;
        $prize->save();

        return response()->json(['status' => true]);
    }
}
