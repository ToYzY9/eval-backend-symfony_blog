-- MySQL Workbench Forward Engineering

SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0;
SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0;
SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';

-- -----------------------------------------------------
-- Schema db-eval-backend-symfony_blog
-- -----------------------------------------------------

-- -----------------------------------------------------
-- Schema db-eval-backend-symfony_blog
-- -----------------------------------------------------
CREATE SCHEMA IF NOT EXISTS `db-eval-backend-symfony_blog` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci ;
USE `db-eval-backend-symfony_blog` ;

-- -----------------------------------------------------
-- Table `db-eval-backend-symfony_blog`.`user`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `db-eval-backend-symfony_blog`.`user` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(180) NOT NULL,
  `roles` JSON NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `username` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE INDEX `UNIQ_IDENTIFIER_EMAIL` (`email` ASC) VISIBLE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_0900_ai_ci;


-- -----------------------------------------------------
-- Table `db-eval-backend-symfony_blog`.`article`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `db-eval-backend-symfony_blog`.`article` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `content` LONGTEXT NOT NULL,
  `created_at` DATETIME NOT NULL,
  `updated_at` DATETIME NOT NULL,
  `author_id` INT NOT NULL,
  PRIMARY KEY (`id`),
  INDEX `IDX_23A0E66F675F31B` (`author_id` ASC) VISIBLE,
  CONSTRAINT `FK_23A0E66F675F31B`
    FOREIGN KEY (`author_id`)
    REFERENCES `db-eval-backend-symfony_blog`.`user` (`id`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_0900_ai_ci;


-- -----------------------------------------------------
-- Table `db-eval-backend-symfony_blog`.`category`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `db-eval-backend-symfony_blog`.`category` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id`))
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_0900_ai_ci;


-- -----------------------------------------------------
-- Table `db-eval-backend-symfony_blog`.`article_category`
-- -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `db-eval-backend-symfony_blog`.`article_category` (
  `article_id` INT NOT NULL,
  `category_id` INT NOT NULL,
  PRIMARY KEY (`article_id`, `category_id`),
  INDEX `IDX_53A4EDAA7294869C` (`article_id` ASC) VISIBLE,
  INDEX `IDX_53A4EDAA12469DE2` (`category_id` ASC) VISIBLE,
  CONSTRAINT `FK_53A4EDAA12469DE2`
    FOREIGN KEY (`category_id`)
    REFERENCES `db-eval-backend-symfony_blog`.`category` (`id`)
    ON DELETE CASCADE,
  CONSTRAINT `FK_53A4EDAA7294869C`
    FOREIGN KEY (`article_id`)
    REFERENCES `db-eval-backend-symfony_blog`.`article` (`id`)
    ON DELETE CASCADE)
ENGINE = InnoDB
DEFAULT CHARACTER SET = utf8mb4
COLLATE = utf8mb4_0900_ai_ci;


SET SQL_MODE=@OLD_SQL_MODE;
SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS;
SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS;
