<form id="import-form" method="post" action="{{ admin_url('lottery_chances/import') }}" enctype="multipart/form-data">
    @csrf
    <div class="modal-body">
        <div class="form-group">
            <label>选择 文件（支持 .xlsx / .xls / .csv）</label>
            <input type="file" name="excel_file" class="form-control" accept=".xlsx,.xls,.csv" required>
            <small class="text-muted">
                第一行请包含：活动ID、手机号、抽奖次数（或 activity_id / phone / num）
            </small>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">取消</button>
        <button type="submit" class="btn btn-primary">开始导入</button>
    </div>
</form>

<script>
    (function() {
        const form = document.getElementById('import-form');
        if (!form) return;

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = true;

            const fd = new FormData(form);

            fetch(form.action, {
                    method: 'POST',
                    credentials: 'same-origin',
                    body: fd
                })
                .then(res => res.json().catch(() => ({
                    status: false,
                    message: '返回数据解析失败'
                })))
                .then(json => {
                    const msg = json.message || '操作完成';
                    if (json.status) {
                        // 若页面有 SweetAlert2 (Swal)，优先用它；否则用 alert
                        if (window.Swal) {
                            Swal.fire({
                                icon: 'success',
                                title: '成功',
                                html: msg
                            }).then(() => location.reload());
                        } else {
                            alert(msg);
                            location.reload();
                        }
                    } else {
                        if (window.Swal) {
                            Swal.fire({
                                icon: 'error',
                                title: '失败',
                                html: msg
                            });
                        } else {
                            alert(msg);
                        }
                    }
                })
                .catch(err => {
                    console.error('import error', err);
                    if (window.Swal) Swal.fire({
                        icon: 'error',
                        title: '异常',
                        text: '导入异常，请查看日志'
                    });
                    else alert('导入异常，请查看日志');
                })
                .finally(() => {
                    submitBtn.disabled = false;
                });
        });
    })();
</script>