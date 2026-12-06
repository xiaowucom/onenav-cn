-- 小吾导航种子库（文本版，由 db/onenav.simple.db3 导出；二进制 .db3 不进仓库）
-- 首次运行时 index.php 会用此文件重建 db/onenav.simple.db3，再复制为 data/onenav.db3。
BEGIN TRANSACTION;
CREATE TABLE "on_categorys" (
  "id" INTEGER NOT NULL PRIMARY KEY AUTOINCREMENT,
  "name" TEXT(32) NOT NULL,
  "add_time" TEXT(10) NOT NULL,
  "up_time" TEXT(10) DEFAULT '',
  "weight" integer(3) NOT NULL DEFAULT 0,
  "property" integer(1) NOT NULL DEFAULT 0,
  "description" TEXT(128) DEFAULT '', font_icon TEXT(32), fid INTEGER DEFAULT 0 NOT NULL,
  CONSTRAINT "name" UNIQUE ("name")
);
INSERT INTO "on_categorys" VALUES(1,'常用','1796599156','1796599156',99,0,'每天都会打开的网站','fa fa-star',0);
INSERT INTO "on_categorys" VALUES(2,'学习阅读','1796599156','1796599156',90,0,'学习资料与阅读','fa fa-book',0);
INSERT INTO "on_categorys" VALUES(3,'实用工具','1796599156','1796599156',80,0,'顺手的小工具','fa fa-wrench',0);
CREATE TABLE on_db_logs (
	id INTEGER NOT NULL PRIMARY KEY AUTOINCREMENT,
	sql_name TEXT(32) NOT NULL,
	update_time NUMERIC NOT NULL,
	status TEXT(5) DEFAULT "TRUE" NOT NULL,
	extra TEXT(512),
	CONSTRAINT on_db_logs_UN UNIQUE (sql_name)
);
INSERT INTO "on_db_logs" VALUES(1,'on_db_logs.sql',1646703360,'TRUE',NULL);
INSERT INTO "on_db_logs" VALUES(6,'20220308.sql',1646713101,'TRUE',NULL);
INSERT INTO "on_db_logs" VALUES(7,'20220314.sql',1647245924,'TRUE',NULL);
INSERT INTO "on_db_logs" VALUES(8,'20220413.sql',1649937820,'TRUE',NULL);
INSERT INTO "on_db_logs" VALUES(9,'20220414.sql',1649937820,'TRUE',NULL);
INSERT INTO "on_db_logs" VALUES(10,'20220311.sql',1650270366,'TRUE',NULL);
INSERT INTO "on_db_logs" VALUES(11,'20220419.sql',1650618746,'TRUE',NULL);
INSERT INTO "on_db_logs" VALUES(12,'20221114.sql',1669700104,'TRUE',NULL);
INSERT INTO "on_db_logs" VALUES(13,'20221129.sql',1669700104,'TRUE',NULL);
INSERT INTO "on_db_logs" VALUES(14,'20241209.sql',1734409095,'TRUE',NULL);
CREATE TABLE "on_links" (
  "id" INTEGER NOT NULL,
  "fid" INTEGER(5) NOT NULL,
  "title" TEXT(64) NOT NULL,
  "url" TEXT(256) NOT NULL,
  "description" TEXT(256),
  "add_time" TEXT(10) NOT NULL,
  "up_time" TEXT(10),
  "weight" integer(3) NOT NULL DEFAULT 0,
  "property" integer(1) NOT NULL DEFAULT 0,
  "click" integer NOT NULL DEFAULT 0, topping INTEGER DEFAULT 0 NOT NULL, url_standby TEXT(256), font_icon TEXT(512), check_status INTEGER DEFAULT (0) NOT NULL, last_checked_time TEXT,
  PRIMARY KEY ("id"),
  CONSTRAINT "url" UNIQUE ("url")
);
INSERT INTO "on_links" VALUES(1,1,'百度','https://www.baidu.com','中文搜索引擎','1796599156',NULL,99,0,0,0,NULL,NULL,0,NULL);
INSERT INTO "on_links" VALUES(2,1,'哔哩哔哩','https://www.bilibili.com','视频弹幕网站','1796599156',NULL,90,0,0,0,NULL,NULL,0,NULL);
INSERT INTO "on_links" VALUES(3,1,'知乎','https://www.zhihu.com','问答社区','1796599156',NULL,80,0,0,0,NULL,NULL,0,NULL);
INSERT INTO "on_links" VALUES(4,1,'GitHub','https://github.com','代码托管与开源社区','1796599156',NULL,70,0,0,0,NULL,NULL,0,NULL);
INSERT INTO "on_links" VALUES(5,1,'微博','https://weibo.com','社交媒体','1796599156',NULL,60,0,0,0,NULL,NULL,0,NULL);
INSERT INTO "on_links" VALUES(6,2,'菜鸟教程','https://www.runoob.com','编程入门教程','1796599156',NULL,99,0,0,0,NULL,NULL,0,NULL);
INSERT INTO "on_links" VALUES(7,2,'MDN','https://developer.mozilla.org/zh-CN/','Web 开发文档','1796599156',NULL,90,0,0,0,NULL,NULL,0,NULL);
INSERT INTO "on_links" VALUES(8,2,'阮一峰的网络日志','https://www.ruanyifeng.com/blog/','技术与思考随笔','1796599156',NULL,80,0,0,0,NULL,NULL,0,NULL);
INSERT INTO "on_links" VALUES(9,2,'微信读书','https://weread.qq.com','在线阅读','1796599156',NULL,70,0,0,0,NULL,NULL,0,NULL);
INSERT INTO "on_links" VALUES(10,3,'站长工具','https://tool.chinaz.com','站长常用工具箱','1796599156',NULL,99,0,0,0,NULL,NULL,0,NULL);
INSERT INTO "on_links" VALUES(11,3,'JSON 在线解析','https://www.json.cn','JSON 格式化与校验','1796599156',NULL,90,0,0,0,NULL,NULL,0,NULL);
INSERT INTO "on_links" VALUES(12,3,'12306','https://www.12306.cn','火车票官方购票','1796599156',NULL,80,0,0,0,NULL,NULL,0,NULL);
CREATE TABLE on_options (
  "id" INTEGER NOT NULL PRIMARY KEY AUTOINCREMENT,
  "key" TEXT(64) NOT NULL,
  "value" TEXT,
  "extend" TEXT,
  CONSTRAINT "option_key_only" UNIQUE ("key" ASC)
);
INSERT INTO "on_options" VALUES(1,'theme','minima',NULL);
INSERT INTO "on_options" VALUES(2,'s_site','a:6:{s:5:"title";s:12:"小吾导航";s:4:"logo";s:0:"";s:8:"subtitle";s:18:"我的个人导航";s:8:"keywords";s:64:"小吾导航,个人导航,书签管理,网址导航,开源导航";s:11:"description";s:126:"小吾导航是一款使用 PHP + SQLite3 开发的简约导航/书签管理器，免费开源。基于 OneNav 二次开发。";s:13:"custom_header";s:0:"";}',NULL);
INSERT INTO "on_options" VALUES(3,'s_transition_page','a:3:{s:7:"control";s:3:"off";s:17:"visitor_stay_time";i:5;s:15:"admin_stay_time";i:0;}',NULL);
INSERT INTO "on_options" VALUES(4,'s_themes','{"pc_theme":"minima","mobile_theme":"minima"}',NULL);
CREATE TABLE on_shares (
	id INTEGER NOT NULL PRIMARY KEY AUTOINCREMENT,
	sid TEXT(8) NOT NULL,
	add_time TEXT(10) NOT NULL,
	expire_time TEXT(10) NOT NULL,
	password TEXT(16),
	cid INTEGER NOT NULL,
	note TEXT(2048)
);
CREATE UNIQUE INDEX on_db_logs_sql_name_IDX ON on_db_logs (sql_name);
CREATE INDEX "on_options_id_IDX"
ON "on_options" (
  "id" ASC,
  "key" ASC
);
CREATE INDEX "on_options_key_IDX"
ON "on_options" (
  "key" ASC
);
CREATE UNIQUE INDEX on_shares_sid_IDX ON on_shares (sid);
DELETE FROM "sqlite_sequence";
INSERT INTO "sqlite_sequence" VALUES('on_categorys',19);
INSERT INTO "sqlite_sequence" VALUES('on_db_logs',14);
INSERT INTO "sqlite_sequence" VALUES('on_options',4);
COMMIT;
