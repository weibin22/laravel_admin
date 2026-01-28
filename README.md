

admin部署



1. .env正确配置
2. app/Services/UrlsClass.php 修改图片上传和api地址
3. config/filesystems.php 修改public 存储的url
4. nginx 
``` conf
  location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
```
5. `php artisan storage:link`

