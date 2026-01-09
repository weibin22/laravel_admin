<form id="import-express-form"
    method="post"
    action="{{ admin_url('goods_order_lst/import-express') }}"
    enctype="multipart/form-data">
    @csrf
    <div class="modal-body">
        <div class="form-group">
            <label>选择 Excel 文件 <span class="text-danger">*</span></label>
            <input type="file"
                name="excel_file"
                class="form-control"
                accept=".xlsx,.xls"
                required>
            <small class="text-muted">
                第一行表头必须包含：<strong>网店订单号</strong>（或 订单号 / order_no）<br>
                可选列：<strong>物流公司</strong>（或 快递公司）、<strong>物流单号</strong>（或 快递单号）
            </small>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">取消</button>
        <button type="submit" class="btn btn-primary">
            <i class="feather icon-upload"></i> 开始导入
        </button>
    </div>
</form>

<script>
    (function() {
        const form = document.getElementById('import-express-form');
        if (!form) return;

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const submitBtn = form.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="feather icon-loader spin"></i> 导入中...';

            const fd = new FormData(form);

            fetch(form.action, {
                    method: 'POST',
                    credentials: 'same-origin',
                    body: fd
                })
                .then(res => res.json().catch(() => ({
                    status: false,
                    message: '服务器响应解析失败'
                })))
                .then(json => {
                    const msg = json.message || '操作完成';

                    if (json.status) {
                        if (window.Swal) {
                            Swal.fire({
                                icon: 'success',
                                title: '导入成功',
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
                                title: '导入失败',
                                html: msg
                            });
                        } else {
                            alert(msg);
                        }
                    }
                })
                .catch(err => {
                    console.error('物流导入错误:', err);
                    if (window.Swal) {
                        Swal.fire({
                            icon: 'error',
                            title: '异常',
                            text: '导入过程发生异常，请查看服务器日志'
                        });
                    } else {
                        alert('导入异常，请查看日志');
                    }
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="feather icon-upload"></i> 开始导入';
                });
        });
    })();
</script>