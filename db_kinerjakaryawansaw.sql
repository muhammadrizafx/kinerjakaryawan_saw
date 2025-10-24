/*
Navicat MySQL Data Transfer

Source Server         : mysql
Source Server Version : 50624
Source Host           : 127.0.0.1:3306
Source Database       : db_kinerjakaryawansaw

Target Server Type    : MYSQL
Target Server Version : 50624
File Encoding         : 65001

Date: 2020-06-04 15:57:09
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for tbl_alternatif
-- ----------------------------
DROP TABLE IF EXISTS `tbl_alternatif`;
CREATE TABLE `tbl_alternatif` (
  `kode` varchar(255) DEFAULT NULL,
  `nama_karyawan` varchar(255) DEFAULT NULL,
  `produktifitas_pekerjaan` varchar(255) DEFAULT NULL,
  `komunikasi` varchar(255) DEFAULT NULL,
  `kerjasama` varchar(255) DEFAULT NULL,
  `tanggung_jawab` varchar(255) DEFAULT NULL,
  `kehadiran` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of tbl_alternatif
-- ----------------------------
INSERT INTO `tbl_alternatif` VALUES ('1', 'Rudi', '4', '2', '4', '2', '2');
INSERT INTO `tbl_alternatif` VALUES ('2', 'Ridwan', '4', '4', '4', '2', '2');
INSERT INTO `tbl_alternatif` VALUES ('3', 'Ocha', '4', '2', '2', '4', '4');
INSERT INTO `tbl_alternatif` VALUES ('4', 'Sukma', '3', '4', '3', '2', '2');
INSERT INTO `tbl_alternatif` VALUES ('5', 'Gusti', '4', '3', '2', '4', '2');

-- ----------------------------
-- Table structure for tbl_rangking
-- ----------------------------
DROP TABLE IF EXISTS `tbl_rangking`;
CREATE TABLE `tbl_rangking` (
  `id_prediksi` varchar(255) DEFAULT NULL,
  `nama_rumah` varchar(255) DEFAULT NULL,
  `nilai_akhir` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of tbl_rangking
-- ----------------------------
INSERT INTO `tbl_rangking` VALUES ('P0001', 'Rudi', '0.8');
INSERT INTO `tbl_rangking` VALUES ('P0002', 'Ridwan', '0.9');
INSERT INTO `tbl_rangking` VALUES ('P0003', 'Ocha', '0.75');
INSERT INTO `tbl_rangking` VALUES ('P0004', 'Sukma', '0.775');
INSERT INTO `tbl_rangking` VALUES ('P0005', 'Gusti', '0.7');

-- ----------------------------
-- Table structure for tbl_user
-- ----------------------------
DROP TABLE IF EXISTS `tbl_user`;
CREATE TABLE `tbl_user` (
  `user` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of tbl_user
-- ----------------------------
INSERT INTO `tbl_user` VALUES ('admin', 'admin');
SET FOREIGN_KEY_CHECKS=1;
