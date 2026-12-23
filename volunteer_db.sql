/*
 Navicat Premium Dump SQL

 Source Server         : localhost_3306
 Source Server Type    : MySQL
 Source Server Version : 50726 (5.7.26)
 Source Host           : localhost:3306
 Source Schema         : volunteer_db

 Target Server Type    : MySQL
 Target Server Version : 50726 (5.7.26)
 File Encoding         : 65001

 Date: 23/12/2026 19:29:18
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for activity
-- ----------------------------
DROP TABLE IF EXISTS `activity`;
CREATE TABLE `activity`  (
  `act_id` int(11) NOT NULL AUTO_INCREMENT COMMENT '活动ID',
  `act_title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '活动标题',
  `act_content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '活动详情',
  `act_address` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL COMMENT '地点',
  `act_start_time` datetime NULL DEFAULT NULL COMMENT '开始时间',
  `act_end_time` datetime NULL DEFAULT NULL COMMENT '结束时间',
  `need_num` int(11) NOT NULL COMMENT '招募人数',
  `sign_num` int(11) NULL DEFAULT 0 COMMENT '已报名人数',
  `act_status` tinyint(4) NULL DEFAULT 1 COMMENT '1开启 0关闭',
  `create_at` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `act_intro` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL COMMENT '活动简介',
  `act_hour` decimal(4, 1) NULL DEFAULT 0.0 COMMENT '志愿时长',
  `act_deadline` datetime NULL DEFAULT NULL COMMENT '报名截止时间',
  `act_category` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL COMMENT '活动分类',
  PRIMARY KEY (`act_id`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 6 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of activity
-- ----------------------------
INSERT INTO `activity` VALUES (1, '捡垃圾', '拿袋子捡草坪上的垃圾', '操场', '2026-12-18 16:37:00', '2026-12-20 16:37:00', 6, 0, 1, '2026-12-23 16:37:30', NULL, 0.0, '2026-12-17 18:04:00', NULL);
INSERT INTO `activity` VALUES (2, '校园图书馆图书整理志愿', '协助图书馆工作人员整理书架，归类图书，擦拭阅览桌椅，维持图书馆安静秩序，要求细心有耐心。', '图书馆一楼', '2026-12-25 08:00:00', '2026-12-25 12:00:00', 20, 1, 1, '2026-12-23 16:44:16', NULL, 0.0, '2026-12-24 18:05:00', NULL);
INSERT INTO `activity` VALUES (3, '校园迎新引导志愿活动', '新生报到期间在校门口、教学楼进行引导，帮助新生搬运行李，指引报到地点，热情接待新生。', '学校正门', '2026-12-26 07:30:00', '2026-12-26 11:30:00', 30, 1, 1, '2026-12-23 16:44:16', NULL, 0.0, '2026-12-25 18:05:00', NULL);
INSERT INTO `activity` VALUES (4, '校园公园环保清洁志愿', '清理校园公园绿化带垃圾，捡拾塑料瓶纸屑，宣传爱护环境，倡导文明校园。', '校园中心公园', '2026-12-27 14:00:00', '2026-12-27 17:00:00', 15, 1, 1, '2026-12-23 16:44:16', NULL, 0.0, '2026-12-26 18:04:00', NULL);
INSERT INTO `activity` VALUES (5, '敬老院慰问志愿服务', '前往校外敬老院陪伴老人聊天，帮助打扫卫生，表演简单节目，关爱老年群体。', '城东敬老院', '2026-12-23 09:00:00', '2026-12-28 12:30:00', 12, 0, 1, '2026-12-23 16:44:16', NULL, 0.0, '2026-12-22 18:03:00', NULL);

-- ----------------------------
-- Table structure for admin
-- ----------------------------
DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin`  (
  `admin_id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_user` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `admin_pwd` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `admin_name` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL,
  PRIMARY KEY (`admin_id`) USING BTREE,
  UNIQUE INDEX `admin_user`(`admin_user`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of admin
-- ----------------------------
INSERT INTO `admin` VALUES (1, 'admin', 'e10adc3949ba59abbe56e057f20f883e', '系统管理员');

-- ----------------------------
-- Table structure for notice
-- ----------------------------
DROP TABLE IF EXISTS `notice`;
CREATE TABLE `notice`  (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NULL DEFAULT NULL,
  `content` text CHARACTER SET utf8 COLLATE utf8_general_ci NULL,
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `is_show` tinyint(4) NULL DEFAULT 1,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE = MyISAM AUTO_INCREMENT = 5 CHARACTER SET = utf8 COLLATE = utf8_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of notice
-- ----------------------------
INSERT INTO `notice` VALUES (1, '志愿活动报名提醒', '本学期志愿活动陆续开放报名，请同学们留意截止时间，名额报满自动关闭报名。', '2026-12-23 17:22:32', 1);
INSERT INTO `notice` VALUES (2, '志愿时长说明', '志愿时长在管理员审核通过且活动结束后统一录入，可在个人中心查看累计时长。', '2026-12-23 17:22:32', 1);
INSERT INTO `notice` VALUES (3, '系统维护通知', '本平台将在周末凌晨进行维护，维护期间暂时无法提交报名，请避开该时段操作。', '2026-12-23 17:22:32', 0);
INSERT INTO `notice` VALUES (4, '系统维护', '2026.12.23一天维护，不对外开放', '2026-12-23 19:05:42', 1);

-- ----------------------------
-- Table structure for sign_up
-- ----------------------------
DROP TABLE IF EXISTS `sign_up`;
CREATE TABLE `sign_up`  (
  `sign_id` int(11) NOT NULL AUTO_INCREMENT,
  `stu_id` int(11) NOT NULL,
  `act_id` int(11) NOT NULL,
  `sign_status` tinyint(4) NULL DEFAULT 0 COMMENT '0待审核 1通过 2拒绝',
  `service_hour` decimal(5, 1) NULL DEFAULT 0.0 COMMENT '服务时长',
  `sign_time` datetime NULL DEFAULT CURRENT_TIMESTAMP,
  `is_finish` tinyint(4) NULL DEFAULT 0 COMMENT '0未结束，1管理员确认结束，发放时长',
  PRIMARY KEY (`sign_id`) USING BTREE,
  INDEX `stu_id`(`stu_id`) USING BTREE,
  INDEX `act_id`(`act_id`) USING BTREE,
  CONSTRAINT `sign_up_ibfk_1` FOREIGN KEY (`stu_id`) REFERENCES `student` (`stu_id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `sign_up_ibfk_2` FOREIGN KEY (`act_id`) REFERENCES `activity` (`act_id`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of sign_up
-- ----------------------------
INSERT INTO `sign_up` VALUES (1, 1, 4, 1, 2.5, '2026-12-23 18:05:33', 0);
INSERT INTO `sign_up` VALUES (2, 2, 2, 1, 2.0, '2026-12-23 18:08:50', 0);
INSERT INTO `sign_up` VALUES (3, 3, 3, 1, 8.0, '2026-12-23 19:02:55', 0);

-- ----------------------------
-- Table structure for student
-- ----------------------------
DROP TABLE IF EXISTS `student`;
CREATE TABLE `student`  (
  `stu_id` int(11) NOT NULL AUTO_INCREMENT COMMENT '学生id',
  `stu_username` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '学号登录账号',
  `stu_pwd` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '密码',
  `stu_name` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT '姓名',
  `stu_class` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL COMMENT '班级',
  `stu_phone` varchar(11) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL COMMENT '手机号',
  `create_time` datetime NULL DEFAULT CURRENT_TIMESTAMP COMMENT '创建时间',
  `total_hour` decimal(5, 1) NULL DEFAULT 0.0 COMMENT '累计志愿时长',
  PRIMARY KEY (`stu_id`) USING BTREE,
  UNIQUE INDEX `stu_username`(`stu_username`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 4 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Records of student
-- ----------------------------
INSERT INTO `student` VALUES (1, '202421314233', '202cb962ac59075b964b07152d234b70', '张三', '信计242', '19128275697', '2026-12-23 16:25:41', 2.5);
INSERT INTO `student` VALUES (2, '202421314232', '202cb962ac59075b964b07152d234b70', '陈芷玲', '信计242', '13435978597', '2026-12-23 18:08:04', 2.0);
INSERT INTO `student` VALUES (3, '202421324102', '202cb962ac59075b964b07152d234b70', '阮雅琦', '统计241', '15963232589', '2026-12-23 19:02:32', 11.0);

SET FOREIGN_KEY_CHECKS = 1;
