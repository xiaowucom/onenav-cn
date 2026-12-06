# 小吾导航（Docker 部署说明）

使用 PHP + SQLite 3 开发的简约导航 / 书签管理器，基于 OneNav 二次开发。

## 功能特色

* 支持后台管理
* 支持私有链接
* 支持多种主题风格（内置 minima 极简主题与 default2 两套模板）
* 支持链接信息自动识别
* 支持 API

## 安装

**常规安装：**

1. 需安装 PHP 环境，并确保支持 SQLite3
2. 下载源码解压到站点根目录
3. 打开首页，按提示设置管理员账号、密码、邮箱即可完成初始化
4. 访问后台：`http://IP/index.php?c=login`

**Docker 部署：**

```bash
docker run -itd --name="onenav-cn" -p 80:80 \
    -e USER='xiaowu' -e PASSWORD='请改成你自己的密码' \
    -v /data/onenav:/data/wwwroot/default/data \
    helloz/onenav
```

* `USER`：设置用户名
* `PASSWORD`：设置密码（6-16 位，字母、数字与 `!@#%^*.()`）
* `/data/onenav`：本机挂载目录，用于持久存储数据。

> 更多说明请参考仓库根目录的 README.md。

## 鸣谢

OneNav 诞生离不开以下项目，在此表示感谢（排名不分先后）。

* [LayUI](https://github.com/sentsin/layui)
* [Medoo](https://github.com/catfan/Medoo)
