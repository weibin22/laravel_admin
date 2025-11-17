<div style="font-size:12px; line-height:1.9;">
    <!-- 强制修复 label 文字颜色 -->
    <style>
        .prize-inline-container .label {
            color: #222 !important;
            font-weight: 600;
        }
        .prize-inline-container .label-info    { background:#d1ecf1 !important; }
        .prize-inline-container .label-success { background:#d4edda !important; }
    </style>

    <div class="prize-inline-container">
        @forelse($prizes as $prize)
            <div style="border-bottom:1px dashed #ddd; padding:6px 0; display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <strong>{{ $prize->name }}</strong>
                    <span style="color:#888; margin-left:4px;">({{ $prize->type_label }})</span>

                    @if($prize->target_name)
                        <span style="color:#0d94ea; margin-left:6px;">
                            → {{ $prize->target_name }}
                        </span>
                    @endif

                    @if($prize->target_image && trim($prize->target_image))
                        <img src="{{ config('filesystems.public.url') . '/' . ltrim($prize->target_image, '/') }}"
                             style="width:22px; height:22px; margin-left:6px; vertical-align:middle; border-radius:3px; border:1px solid #eee;"
                             onerror="this.style.display='none'">
                    @endif
                </div>

                <div style="white-space:nowrap;">
                    库存 <span class="label label-info">{{ $prize->stock }}</span>
                    　
                    数量 <span class="label label-success">{{ $prize->target_num }}</span>
                </div>
            </div>
        @empty
            <div style="color:#aaa; padding:8px 0;">暂无奖品</div>
        @endforelse
    </div>
</div>
