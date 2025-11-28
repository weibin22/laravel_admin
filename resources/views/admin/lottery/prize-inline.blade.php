<div style="font-family: -apple-system,system-ui,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif; max-width: 580px; margin: 0 auto;">
    <div style="background:#fff; border-radius:20px; overflow:hidden; box-shadow:0 16px 48px rgba(0,0,0,0.11); border:1px solid rgba(0,0,0,0.05);">
        @forelse($prizes as $prize)
        @php
        // 计算剩余比例（剩余库存 / 总库存）
        $percent = $prize->stock > 0 ? round(($prize->current_stock / $prize->stock) * 100, 1) : 0;
        $percent = min($percent, 100);

        // 颜色逻辑：>50% 绿，20-50% 橙，<20% 红
            $barColor=$percent>= 50 ? 'linear-gradient(90deg, #00c853, #69f0ae)' :
            ($percent >= 20 ? 'linear-gradient(90deg, #ff9100, #ffb74d)' :
            'linear-gradient(90deg, #ff1744, #ff8a80)');
            $leftBar = $percent >= 50 ? '#00c853' : ($percent >= 20 ? '#ff9100' : '#ff1744');
            @endphp

            <div style="padding:22px 28px; display:grid; grid-template-columns:1fr auto; gap:20px; align-items:center;
                        border-bottom:1px solid #f5f5f5; position:relative; overflow:hidden;">

                <!-- 左侧状态竖线 -->
                <div style="position:absolute; left:0; top:0; bottom:0; width:5px; background:{{ $leftBar }}; border-radius:0 5px 5px 0;"></div>

                <!-- 左边：奖品信息 -->
                <div style="display:flex; align-items:center; gap:18px; min-width:0;">
                    @if($prize->target_image && trim($prize->target_image))
                    <img src="{{ config('filesystems.public.url') . '/' . ltrim($prize->target_image, '/') }}"
                        style="width:56px; height:56px; border-radius:16px; object-fit:cover; flex-shrink:0;
                                    box-shadow:0 6px 20px rgba(0,0,0,0.15); border:3px solid #fff;"
                        onerror="this.style.display='none'">
                    @endif

                    <div style="min-width:0;">
                        <div style="font-weight:800; font-size:18px; color:#1a1a1a; margin-bottom:6px;
                                    white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                            {{ $prize->name }}
                        </div>
                        <div style="font-size:14px; color:#666;">
                            <span style="background:#f8f9fa; padding:4px 10px; border-radius:8px; font-weight:500;">
                                {{ $prize->type_label }}
                            </span>
                            @if($prize->target_name)
                            <span style="color:#0066ff; font-weight:600; margin-left:12px; background:rgba(0,102,255,0.08); padding:4px 10px; border-radius:8px;">
                                {{ $prize->target_name }}
                            </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- 右边：三个核心数据 + 进度条 -->
                <div style="text-align:right; font-size:14px; min-width:160px;">
                    <!-- 奖励个数 -->
                    <div style="margin-bottom:10px;">
                        <div style="color:#999; font-size:13px;">奖励个数</div>
                        <div style="font-weight:800; font-size:24px; color:#1a1a1a;">{{ $prize->target_num }}</div>
                    </div>

                    <!-- 总库存 -->
                    <div style="margin-bottom:8px; color:#888; font-size:13px;">
                        总库存 <span style="font-weight:700; color:#666; font-size:18px;">{{ $prize->stock }}</span>
                    </div>

                    <!-- 剩余库存 + 进度条 -->
                    <div>
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                            <span style="color:#888; font-size:13px;">剩余库存</span>
                            <span style="font-weight:800; font-size:18px; color:{{ $percent >= 20 ? '#00c853' : '#ff1744' }}">
                                {{ $prize->current_stock }}
                                <span style="font-size:14px; color:#888;">({{ $percent }}%)</span>
                            </span>
                        </div>
                        <div style="width:160px; height:10px; background:#e0e0e0; border-radius:5px; overflow:hidden; margin-left:auto;">
                            <div style="width:{{ $percent }}%; height:100%; background:{{ $barColor }};
                                        border-radius:5px; transition:width .8s cubic-bezier(0.22,1,0.36,1);"></div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div style="padding:100px 28px; text-align:center; color:#ccc; font-size:17px; background:linear-gradient(135deg, #fdfdfd 0%, #f8f9fa 100%);">
                <div style="font-size:64px; margin-bottom:20px; opacity:0.3;">Trophy</div>
                暂无奖品
            </div>
            @endforelse
    </div>
</div>