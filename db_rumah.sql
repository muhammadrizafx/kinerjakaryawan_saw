/*
Navicat MySQL Data Transfer

Source Server         : mysql
Source Server Version : 50624
Source Host           : 127.0.0.1:3306
Source Database       : db_rumah

Target Server Type    : MYSQL
Target Server Version : 50624
File Encoding         : 65001

Date: 2018-08-27 19:33:01
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for tbl_alternatif
-- ----------------------------
DROP TABLE IF EXISTS `tbl_alternatif`;
CREATE TABLE `tbl_alternatif` (
  `id_rumah` varchar(255) DEFAULT NULL,
  `nama_rumah` varchar(255) DEFAULT NULL,
  `luas_rumah` varchar(255) DEFAULT NULL,
  `harga` varchar(255) DEFAULT NULL,
  `sertifikat` varchar(255) DEFAULT NULL,
  `jumlah_kamar` varchar(255) DEFAULT NULL,
  `sumber_air` varchar(255) DEFAULT NULL,
  `fasilitas` varchar(255) DEFAULT NULL,
  `akses_pasar` varchar(255) DEFAULT NULL,
  `akses_rumahsakit` varchar(255) DEFAULT NULL,
  `akses_jalanraya` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of tbl_alternatif
-- ----------------------------
INSERT INTO `tbl_alternatif` VALUES ('1', 'Rumah_A1', '3', '2', '3', '2', '2', '5', '4', '4', '2');
INSERT INTO `tbl_alternatif` VALUES ('2', 'Rumah_A2', '3', '2', '3', '2', '2', '4', '5', '3', '2');
INSERT INTO `tbl_alternatif` VALUES ('3', 'Rumah_A3', '4', '2', '2', '3', '2', '3', '2', '3', '3');
INSERT INTO `tbl_alternatif` VALUES ('4', 'Rumah_A4', '2', '2', '2', '1', '2', '4', '3', '4', '3');
INSERT INTO `tbl_alternatif` VALUES ('5', 'Rumah_A5', '2', '1', '3', '1', '1', '4', '3', '5', '2');
INSERT INTO `tbl_alternatif` VALUES ('6', 'Rumah_A6', '3', '2', '3', '2', '2', '4', '3', '4', '2');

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
INSERT INTO `tbl_rangking` VALUES ('P0001', 'Rumah_A1', '0.737');
INSERT INTO `tbl_rangking` VALUES ('P0002', 'Rumah_A2', '0.805');
INSERT INTO `tbl_rangking` VALUES ('P0003', 'Rumah_A3', '0.716');
INSERT INTO `tbl_rangking` VALUES ('P0004', 'Rumah_A4', '0.799');
INSERT INTO `tbl_rangking` VALUES ('P0005', 'Rumah_A5', '0.774');
INSERT INTO `tbl_rangking` VALUES ('P0006', 'Rumah_A6', '0.724');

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
