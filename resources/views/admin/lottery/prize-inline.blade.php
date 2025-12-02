{{-- resources/views/admin/lottery/prize-inline.blade.php --}}
<div style="padding:16px 20px 8px; background:#fafbfc; border-radius:0 0 8px 8px; font-family:-apple-system,system-ui,'Segoe UI',sans-serif;">
    @forelse($prizes as $prize)
    @php
    // 超级稳健的图片判断（防 null / 空字符串 / 脏数据）
    $imageUrl = null;
    if (!empty($prize->target_image)) {
    $img = trim($prize->target_image);
    if ($img && $img !== 'null' && $img !== 'undefined' && $img !== '/') {
    $imageUrl = Storage::disk('public')->url($img);
    }
    }

    $total = (int)($prize->stock ?? 0);
    $remain = (int)($prize->current_stock ?? $prize->stock ?? 0);
    $issued = $total - $remain;
    $percent = $total > 0 ? round(($remain / $total) * 100, 1) : 0;
    $percent = min(100, max(0, $percent));
    $barColor = $percent >= 70 ? '#52c41a' : ($percent >= 30 ? '#faad14' : '#ff4d4f');
    @endphp

    <div style="display:flex; align-items:center; height:64px; padding:12px 0; border-bottom:1px solid #f0f0f0;">
        <!-- 奖品图标区（万无一失） -->
        <div style="width:48px; height:48px; flex-shrink:0; margin-right:14px; border-radius:10px; overflow:hidden; background:#f5f5f5; box-shadow:0 2px 8px rgba(0,0,0,0.08);">
            @if($imageUrl)
            <img src="{{ $imageUrl }}"
                style="width:100%; height:100%; object-fit:cover; display:block;"
                onerror="this.style.display='none'; this.parentNode.querySelector('.fallback').style.display='flex';"
                onload="this.style.display='block';">
            @endif
            <div class="fallback" style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; color:#bbb; font-size:18px; {{ $imageUrl ? 'display:none;' : '' }}">
                Gift
            </div>
        </div>

        <!-- 主信息区 -->
        <div style="flex:1; min-width:0;">
            <div style="font-weight:600; font-size:14px; color:#262626; margin-bottom:4px;
                            white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                {{ $prize->name ?? '未命名奖品' }}
                <span style="margin-left:8px; font-weight:normal; color:#8c8c8c; font-size:12px;">
                    {{ $prize->type_label ?? '' }}
                </span>
            </div>

            <!-- 数据 + 进度条 -->
            <div style="display:flex; align-items:center; gap:12px; font-size:13px;">
                <div style="flex:1;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:4px; color:#595959;">
                        <span>已发放 <strong style="color:#d4380d;">{{ $issued }}</strong></span>
                        <span>剩余 <strong style="color:{{ $percent >= 30 ? '#52c41a' : '#ff4d4f' }}">{{ $remain }}</strong> ({{ $percent }}%)</span>
                    </div>
                    <div style="height:7px; background:#e8e8e8; border-radius:4px; overflow:hidden;">
                        <div style="width:{{ $percent }}%; height:100%; background:{{ $barColor }}; border-radius:4px; transition:all .6s ease;"></div>
                    </div>
                </div>

                <div style="color:#595959; white-space:nowrap; padding-left:12px; border-left:1px solid #e8e8e8;">
                    对应ID <strong style="display:block; font-size:18px; color:#262626;">{{ $prize->target_id ?? 0 }}</strong>
                </div>
                <div style="color:#595959; white-space:nowrap; padding-left:12px; border-left:1px solid #e8e8e8;">
                    奖励个数 <strong style="display:block; font-size:18px; color:#262626;">{{ $prize->target_num ?? 0 }}</strong>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div style="text-align:center; padding:40px 20px; color:#bbb; font-size:14px;">
        暂无奖品配置
    </div>
    @endforelse
</div>