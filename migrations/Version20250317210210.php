<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250317210210 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE adresse (id INT AUTO_INCREMENT NOT NULL, user_id INT NOT NULL, adresse VARCHAR(255) NOT NULL, zipcode VARCHAR(5) NOT NULL, city VARCHAR(255) NOT NULL, firstname VARCHAR(50) DEFAULT NULL, lastname VARCHAR(50) DEFAULT NULL, tel VARCHAR(10) DEFAULT NULL, INDEX IDX_C35F0816A76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE medicine (id INT AUTO_INCREMENT NOT NULL, category_id INT DEFAULT NULL, name VARCHAR(50) NOT NULL, type VARCHAR(20) NOT NULL, dosage VARCHAR(30) NOT NULL, price_unit DOUBLE PRECISION NOT NULL, description LONGTEXT NOT NULL, image_file_name VARCHAR(255) DEFAULT NULL, quantity INT NOT NULL, INDEX IDX_58362A8D12469DE2 (category_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE medicine_box (id INT AUTO_INCREMENT NOT NULL, id_med_id INT NOT NULL, purchase_item_id INT NOT NULL, order_item_id INT DEFAULT NULL, expiration_date DATE NOT NULL, INDEX IDX_8387B4A35F098C81 (id_med_id), INDEX IDX_8387B4A39B59827 (purchase_item_id), INDEX IDX_8387B4A3E415FB15 (order_item_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE medicine_category (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(30) NOT NULL, color VARCHAR(6) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE `order` (id INT AUTO_INCREMENT NOT NULL, id_user_id INT NOT NULL, delivery_adresse_id INT NOT NULL, status VARCHAR(20) NOT NULL, order_date DATE NOT NULL, INDEX IDX_F529939879F37AE5 (id_user_id), INDEX IDX_F529939853A24B78 (delivery_adresse_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE order_item (id INT AUTO_INCREMENT NOT NULL, id_order_id INT NOT NULL, price NUMERIC(10, 2) NOT NULL, INDEX IDX_52EA1F09DD4481AD (id_order_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE purchase (id INT AUTO_INCREMENT NOT NULL, id_supp_id INT NOT NULL, purchase_date DATE NOT NULL, INDEX IDX_6117D13BCE737CBB (id_supp_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE purchase_item (id INT AUTO_INCREMENT NOT NULL, id_purchase_id INT NOT NULL, price NUMERIC(10, 2) NOT NULL, INDEX IDX_6FA8ED7D4D9D734E (id_purchase_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE supplier (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, phone VARCHAR(20) NOT NULL, email VARCHAR(100) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, category_id INT NOT NULL, email VARCHAR(180) NOT NULL, roles LONGTEXT NOT NULL COMMENT \'(DC2Type:json)\', password VARCHAR(255) NOT NULL, firstname VARCHAR(100) NOT NULL, lastname VARCHAR(150) NOT NULL, tel VARCHAR(20) NOT NULL, rrps VARCHAR(11) NOT NULL, INDEX IDX_8D93D64912469DE2 (category_id), UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE adresse ADD CONSTRAINT FK_C35F0816A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE medicine ADD CONSTRAINT FK_58362A8D12469DE2 FOREIGN KEY (category_id) REFERENCES medicine_category (id)');
        $this->addSql('ALTER TABLE medicine_box ADD CONSTRAINT FK_8387B4A35F098C81 FOREIGN KEY (id_med_id) REFERENCES medicine (id)');
        $this->addSql('ALTER TABLE medicine_box ADD CONSTRAINT FK_8387B4A39B59827 FOREIGN KEY (purchase_item_id) REFERENCES purchase_item (id)');
        $this->addSql('ALTER TABLE medicine_box ADD CONSTRAINT FK_8387B4A3E415FB15 FOREIGN KEY (order_item_id) REFERENCES order_item (id)');
        $this->addSql('ALTER TABLE `order` ADD CONSTRAINT FK_F529939879F37AE5 FOREIGN KEY (id_user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE `order` ADD CONSTRAINT FK_F529939853A24B78 FOREIGN KEY (delivery_adresse_id) REFERENCES adresse (id)');
        $this->addSql('ALTER TABLE order_item ADD CONSTRAINT FK_52EA1F09DD4481AD FOREIGN KEY (id_order_id) REFERENCES `order` (id)');
        $this->addSql('ALTER TABLE purchase ADD CONSTRAINT FK_6117D13BCE737CBB FOREIGN KEY (id_supp_id) REFERENCES supplier (id)');
        $this->addSql('ALTER TABLE purchase_item ADD CONSTRAINT FK_6FA8ED7D4D9D734E FOREIGN KEY (id_purchase_id) REFERENCES purchase (id)');
        $this->addSql('ALTER TABLE user ADD CONSTRAINT FK_8D93D64912469DE2 FOREIGN KEY (category_id) REFERENCES medicine_category (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE adresse DROP FOREIGN KEY FK_C35F0816A76ED395');
        $this->addSql('ALTER TABLE medicine DROP FOREIGN KEY FK_58362A8D12469DE2');
        $this->addSql('ALTER TABLE medicine_box DROP FOREIGN KEY FK_8387B4A35F098C81');
        $this->addSql('ALTER TABLE medicine_box DROP FOREIGN KEY FK_8387B4A39B59827');
        $this->addSql('ALTER TABLE medicine_box DROP FOREIGN KEY FK_8387B4A3E415FB15');
        $this->addSql('ALTER TABLE `order` DROP FOREIGN KEY FK_F529939879F37AE5');
        $this->addSql('ALTER TABLE `order` DROP FOREIGN KEY FK_F529939853A24B78');
        $this->addSql('ALTER TABLE order_item DROP FOREIGN KEY FK_52EA1F09DD4481AD');
        $this->addSql('ALTER TABLE purchase DROP FOREIGN KEY FK_6117D13BCE737CBB');
        $this->addSql('ALTER TABLE purchase_item DROP FOREIGN KEY FK_6FA8ED7D4D9D734E');
        $this->addSql('ALTER TABLE user DROP FOREIGN KEY FK_8D93D64912469DE2');
        $this->addSql('DROP TABLE adresse');
        $this->addSql('DROP TABLE medicine');
        $this->addSql('DROP TABLE medicine_box');
        $this->addSql('DROP TABLE medicine_category');
        $this->addSql('DROP TABLE `order`');
        $this->addSql('DROP TABLE order_item');
        $this->addSql('DROP TABLE purchase');
        $this->addSql('DROP TABLE purchase_item');
        $this->addSql('DROP TABLE supplier');
        $this->addSql('DROP TABLE user');
    }
}
