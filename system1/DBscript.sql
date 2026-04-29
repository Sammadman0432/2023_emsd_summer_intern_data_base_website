
CREATE DATABASE IF NOT EXISTS `intern_system`;

CREATE TABLE IF NOT EXISTS `user` (
    `userid` INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    `username` VARCHAR(255) NOT NULL UNIQUE,
    `pw` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `position` VARCHAR(255) NOT NULL,
    `premissionid` INT(5) NOT NULL
);

CREATE TABLE IF NOT EXISTS `case` (
    `caseid` INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    `Subject` VARCHAR(255) NOT NULL,
    `Customer` VARCHAR(255) NOT NULL,
    `NOSS` VARCHAR(255) NOT NULL,--nature of service--
    `Channel` VARCHAR(255)  NULL,
	`DIVI`  VARCHAR(10) NULL,
    `CLO` VARCHAR(10)  NULL,
    `DCLO` VARCHAR(10) NULL,
    `SO` VARCHAR(255)  NULL,
    `OU` VARCHAR(255)  NULL,--other users--
    `Case_status` VARCHAR(255) NOT NULL,
    `security` VARCHAR(255) NOT NULL,
    `Created_date` VARCHAR(255) NOT NULL,
    `Last_change` VARCHAR(255) NULL,
    `Remarks` VARCHAR(1000)  NULL,
	`timeid`INT NOT NULL 
);

CREATE TABLE IF NOT EXISTS `log` (
    `logid` INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    `Date` DATETIME NULL,
    `UserId` INT NULL,
    `ActionType` CHAR(1) NULL
);

CREATE TABLE IF NOT EXISTS `premission` (
    `premissionid` INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    `remarks2` VARCHAR(1000) NOT NULL
);
CREATE TABLE IF NOT EXISTS `DEADLINE` (
	`timeid`INT NOT NULL PRIMARY KEY,
	`Acknowledged_Date` INT NULL
	`Extended_Reply_Date`INT NULL
	`Final_Reply_Date`INT NULL);

INSERT INTO `premission` (`remarks2`)
VALUES 
('super user')--can whatever she want--
('normal user')--read &edit , no delete and no log reading--