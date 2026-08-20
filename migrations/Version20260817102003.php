<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260817102003 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP INDEX IDX_APPOINTMENT_DATE ON appointment');
        $this->addSql('ALTER TABLE appointment CHANGE scheduled_at scheduled_at DATETIME NOT NULL, CHANGE status status VARCHAR(255) NOT NULL, CHANGE created_at created_at DATETIME NOT NULL');
        $this->addSql('ALTER TABLE appointment RENAME INDEX idx_appointment_customer TO IDX_FE38F8449395C3F3');
        $this->addSql('ALTER TABLE appointment RENAME INDEX idx_appointment_vehicle TO IDX_FE38F844545317D1');
        $this->addSql('ALTER TABLE audit_log CHANGE created_at created_at DATETIME NOT NULL');
        $this->addSql('ALTER TABLE audit_log RENAME INDEX idx_audit_user TO IDX_F6E1C0F5A76ED395');
        $this->addSql('ALTER TABLE complaint CHANGE status status VARCHAR(255) NOT NULL, CHANGE created_at created_at DATETIME NOT NULL, CHANGE resolved_at resolved_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE complaint RENAME INDEX uniq_complaint_number TO UNIQ_5F2732B596901F54');
        $this->addSql('ALTER TABLE complaint RENAME INDEX idx_complaint_customer TO IDX_5F2732B59395C3F3');
        $this->addSql('ALTER TABLE complaint RENAME INDEX idx_complaint_vehicle TO IDX_5F2732B5545317D1');
        $this->addSql('ALTER TABLE complaint RENAME INDEX idx_complaint_repair TO IDX_5F2732B543833CFF');
        $this->addSql('ALTER TABLE complaint RENAME INDEX idx_complaint_warranty TO IDX_5F2732B52EC1782C');
        $this->addSql('ALTER TABLE customer ADD archived_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE delivery CHANGE delivered_at delivered_at DATETIME NOT NULL');
        $this->addSql('ALTER TABLE delivery RENAME INDEX uniq_delivery_repair TO UNIQ_3781EC1043833CFF');
        $this->addSql('ALTER TABLE delivery RENAME INDEX idx_delivery_employee TO IDX_3781EC10BFBEE0DA');
        $this->addSql('ALTER TABLE diagnostic CHANGE diagnosed_at diagnosed_at DATETIME NOT NULL');
        $this->addSql('ALTER TABLE diagnostic RENAME INDEX idx_diagnostic_repair TO IDX_FA7C888943833CFF');
        $this->addSql('ALTER TABLE diagnostic RENAME INDEX idx_diagnostic_employee TO IDX_FA7C88898C03F15C');
        $this->addSql('ALTER TABLE document CHANGE created_at created_at DATETIME NOT NULL');
        $this->addSql('ALTER TABLE document RENAME INDEX idx_document_customer TO IDX_D8698A769395C3F3');
        $this->addSql('ALTER TABLE document RENAME INDEX idx_document_vehicle TO IDX_D8698A76545317D1');
        $this->addSql('ALTER TABLE document RENAME INDEX idx_document_repair TO IDX_D8698A7643833CFF');
        $this->addSql('ALTER TABLE document RENAME INDEX idx_document_user TO IDX_D8698A76A2B28FE8');
        $this->addSql('ALTER TABLE inventory CHANGE updated_at updated_at DATETIME NOT NULL');
        $this->addSql('ALTER TABLE inventory RENAME INDEX idx_inventory_warehouse TO IDX_B12D4A365080ECDE');
        $this->addSql('ALTER TABLE invoice CHANGE status status VARCHAR(255) NOT NULL, CHANGE paid_amount paid_amount NUMERIC(15, 2) NOT NULL');
        $this->addSql('ALTER TABLE payment CHANGE status status VARCHAR(255) NOT NULL, CHANGE paid_at paid_at DATETIME NOT NULL');
        $this->addSql('ALTER TABLE payment RENAME INDEX uniq_payment_number TO UNIQ_6D28840D96901F54');
        $this->addSql('ALTER TABLE payment RENAME INDEX idx_payment_invoice TO IDX_6D28840D2989F1FD');
        $this->addSql('ALTER TABLE payment RENAME INDEX idx_payment_method TO IDX_6D28840D19883967');
        $this->addSql('ALTER TABLE payment RENAME INDEX idx_payment_employee TO IDX_6D28840D6F8DDD17');
        $this->addSql('ALTER TABLE payment_method RENAME INDEX uniq_payment_method_code TO UNIQ_7B61A1F677153098');
        $this->addSql('ALTER TABLE purchase_order CHANGE status status VARCHAR(255) NOT NULL, CHANGE ordered_at ordered_at DATETIME NOT NULL, CHANGE expected_at expected_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE purchase_order RENAME INDEX uniq_purchase_number TO UNIQ_21E210B296901F54');
        $this->addSql('ALTER TABLE purchase_order RENAME INDEX idx_purchase_supplier TO IDX_21E210B22ADD6D8C');
        $this->addSql('ALTER TABLE purchase_order RENAME INDEX idx_purchase_employee TO IDX_21E210B2B03A8386');
        $this->addSql('ALTER TABLE purchase_order_item RENAME INDEX idx_purchase_item_order TO IDX_5ED948C3A45D7E6A');
        $this->addSql('ALTER TABLE purchase_order_item RENAME INDEX idx_purchase_item_part TO IDX_5ED948C34CE34BEC');
        $this->addSql('ALTER TABLE quality_control CHANGE controlled_at controlled_at DATETIME NOT NULL');
        $this->addSql('ALTER TABLE quality_control RENAME INDEX uniq_quality_repair TO UNIQ_8C0F175743833CFF');
        $this->addSql('ALTER TABLE quality_control RENAME INDEX idx_quality_employee TO IDX_8C0F1757F6D1A74B');
        $this->addSql('ALTER TABLE quotation CHANGE status status VARCHAR(255) NOT NULL, CHANGE created_at created_at DATETIME NOT NULL, CHANGE valid_until valid_until DATETIME DEFAULT NULL, CHANGE accepted_at accepted_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE quotation RENAME INDEX uniq_quotation_number TO UNIQ_474A8DB996901F54');
        $this->addSql('ALTER TABLE quotation RENAME INDEX idx_quotation_repair TO IDX_474A8DB943833CFF');
        $this->addSql('ALTER TABLE quotation RENAME INDEX idx_quotation_employee TO IDX_474A8DB9B03A8386');
        $this->addSql('ALTER TABLE quote_item RENAME INDEX idx_quote_item_quote TO IDX_8DFC7A94DB805178');
        $this->addSql('ALTER TABLE quote_item RENAME INDEX idx_quote_item_part TO IDX_8DFC7A944CE34BEC');
        $this->addSql('ALTER TABLE quote_item RENAME INDEX idx_quote_item_service TO IDX_8DFC7A94ED5CA9E6');
        $this->addSql('ALTER TABLE repair RENAME INDEX uniq_repair_appointment TO UNIQ_8EE43421E5B533F9');
        $this->addSql('ALTER TABLE repair_line RENAME INDEX idx_repair_line_work_task TO IDX_4326016587DB9A4');
        $this->addSql('ALTER TABLE service_catalog RENAME INDEX uniq_service_code TO UNIQ_D4A860DB77153098');
        $this->addSql('ALTER TABLE stock_movement RENAME INDEX idx_stock_movement_warehouse TO IDX_BB1BC1B55080ECDE');
        $this->addSql('ALTER TABLE user CHANGE active active TINYINT NOT NULL, CHANGE email_verified email_verified TINYINT NOT NULL, CHANGE last_login_at last_login_at DATETIME DEFAULT NULL, CHANGE created_at created_at DATETIME NOT NULL');
        $this->addSql('ALTER TABLE user RENAME INDEX uniq_user_employee TO UNIQ_8D93D6498C03F15C');
        $this->addSql('ALTER TABLE warehouse RENAME INDEX uniq_warehouse_code TO UNIQ_ECB38BFC77153098');
        $this->addSql('ALTER TABLE warranty CHANGE starts_at starts_at DATETIME NOT NULL, CHANGE ends_at ends_at DATETIME NOT NULL');
        $this->addSql('ALTER TABLE warranty RENAME INDEX uniq_warranty_repair_line TO UNIQ_88D71CF2D3C020D1');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE appointment CHANGE scheduled_at scheduled_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE status status VARCHAR(30) NOT NULL, CHANGE created_at created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE INDEX IDX_APPOINTMENT_DATE ON appointment (scheduled_at)');
        $this->addSql('ALTER TABLE appointment RENAME INDEX idx_fe38f8449395c3f3 TO IDX_APPOINTMENT_CUSTOMER');
        $this->addSql('ALTER TABLE appointment RENAME INDEX idx_fe38f844545317d1 TO IDX_APPOINTMENT_VEHICLE');
        $this->addSql('ALTER TABLE audit_log CHANGE created_at created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE audit_log RENAME INDEX idx_f6e1c0f5a76ed395 TO IDX_AUDIT_USER');
        $this->addSql('ALTER TABLE complaint CHANGE status status VARCHAR(30) NOT NULL, CHANGE created_at created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE resolved_at resolved_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE complaint RENAME INDEX idx_5f2732b59395c3f3 TO IDX_COMPLAINT_CUSTOMER');
        $this->addSql('ALTER TABLE complaint RENAME INDEX idx_5f2732b543833cff TO IDX_COMPLAINT_REPAIR');
        $this->addSql('ALTER TABLE complaint RENAME INDEX idx_5f2732b5545317d1 TO IDX_COMPLAINT_VEHICLE');
        $this->addSql('ALTER TABLE complaint RENAME INDEX idx_5f2732b52ec1782c TO IDX_COMPLAINT_WARRANTY');
        $this->addSql('ALTER TABLE complaint RENAME INDEX uniq_5f2732b596901f54 TO UNIQ_COMPLAINT_NUMBER');
        $this->addSql('ALTER TABLE customer DROP archived_at');
        $this->addSql('ALTER TABLE delivery CHANGE delivered_at delivered_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE delivery RENAME INDEX idx_3781ec10bfbee0da TO IDX_DELIVERY_EMPLOYEE');
        $this->addSql('ALTER TABLE delivery RENAME INDEX uniq_3781ec1043833cff TO UNIQ_DELIVERY_REPAIR');
        $this->addSql('ALTER TABLE diagnostic CHANGE diagnosed_at diagnosed_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE diagnostic RENAME INDEX idx_fa7c88898c03f15c TO IDX_DIAGNOSTIC_EMPLOYEE');
        $this->addSql('ALTER TABLE diagnostic RENAME INDEX idx_fa7c888943833cff TO IDX_DIAGNOSTIC_REPAIR');
        $this->addSql('ALTER TABLE document CHANGE created_at created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE document RENAME INDEX idx_d8698a769395c3f3 TO IDX_DOCUMENT_CUSTOMER');
        $this->addSql('ALTER TABLE document RENAME INDEX idx_d8698a7643833cff TO IDX_DOCUMENT_REPAIR');
        $this->addSql('ALTER TABLE document RENAME INDEX idx_d8698a76a2b28fe8 TO IDX_DOCUMENT_USER');
        $this->addSql('ALTER TABLE document RENAME INDEX idx_d8698a76545317d1 TO IDX_DOCUMENT_VEHICLE');
        $this->addSql('ALTER TABLE inventory CHANGE updated_at updated_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE inventory RENAME INDEX idx_b12d4a365080ecde TO IDX_INVENTORY_WAREHOUSE');
        $this->addSql('ALTER TABLE invoice CHANGE status status VARCHAR(30) DEFAULT \'DRAFT\' NOT NULL, CHANGE paid_amount paid_amount NUMERIC(15, 2) DEFAULT \'0.00\' NOT NULL');
        $this->addSql('ALTER TABLE payment CHANGE status status VARCHAR(30) NOT NULL, CHANGE paid_at paid_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE payment RENAME INDEX idx_6d28840d6f8ddd17 TO IDX_PAYMENT_EMPLOYEE');
        $this->addSql('ALTER TABLE payment RENAME INDEX idx_6d28840d2989f1fd TO IDX_PAYMENT_INVOICE');
        $this->addSql('ALTER TABLE payment RENAME INDEX idx_6d28840d19883967 TO IDX_PAYMENT_METHOD');
        $this->addSql('ALTER TABLE payment RENAME INDEX uniq_6d28840d96901f54 TO UNIQ_PAYMENT_NUMBER');
        $this->addSql('ALTER TABLE payment_method RENAME INDEX uniq_7b61a1f677153098 TO UNIQ_PAYMENT_METHOD_CODE');
        $this->addSql('ALTER TABLE purchase_order CHANGE status status VARCHAR(40) NOT NULL, CHANGE ordered_at ordered_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE expected_at expected_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE purchase_order RENAME INDEX idx_21e210b2b03a8386 TO IDX_PURCHASE_EMPLOYEE');
        $this->addSql('ALTER TABLE purchase_order RENAME INDEX idx_21e210b22add6d8c TO IDX_PURCHASE_SUPPLIER');
        $this->addSql('ALTER TABLE purchase_order RENAME INDEX uniq_21e210b296901f54 TO UNIQ_PURCHASE_NUMBER');
        $this->addSql('ALTER TABLE purchase_order_item RENAME INDEX idx_5ed948c3a45d7e6a TO IDX_PURCHASE_ITEM_ORDER');
        $this->addSql('ALTER TABLE purchase_order_item RENAME INDEX idx_5ed948c34ce34bec TO IDX_PURCHASE_ITEM_PART');
        $this->addSql('ALTER TABLE quality_control CHANGE controlled_at controlled_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE quality_control RENAME INDEX idx_8c0f1757f6d1a74b TO IDX_QUALITY_EMPLOYEE');
        $this->addSql('ALTER TABLE quality_control RENAME INDEX uniq_8c0f175743833cff TO UNIQ_QUALITY_REPAIR');
        $this->addSql('ALTER TABLE quotation CHANGE status status VARCHAR(30) NOT NULL, CHANGE created_at created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE valid_until valid_until DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE accepted_at accepted_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE quotation RENAME INDEX idx_474a8db9b03a8386 TO IDX_QUOTATION_EMPLOYEE');
        $this->addSql('ALTER TABLE quotation RENAME INDEX idx_474a8db943833cff TO IDX_QUOTATION_REPAIR');
        $this->addSql('ALTER TABLE quotation RENAME INDEX uniq_474a8db996901f54 TO UNIQ_QUOTATION_NUMBER');
        $this->addSql('ALTER TABLE quote_item RENAME INDEX idx_8dfc7a944ce34bec TO IDX_QUOTE_ITEM_PART');
        $this->addSql('ALTER TABLE quote_item RENAME INDEX idx_8dfc7a94db805178 TO IDX_QUOTE_ITEM_QUOTE');
        $this->addSql('ALTER TABLE quote_item RENAME INDEX idx_8dfc7a94ed5ca9e6 TO IDX_QUOTE_ITEM_SERVICE');
        $this->addSql('ALTER TABLE repair RENAME INDEX uniq_8ee43421e5b533f9 TO UNIQ_REPAIR_APPOINTMENT');
        $this->addSql('ALTER TABLE repair_line RENAME INDEX idx_4326016587db9a4 TO IDX_REPAIR_LINE_WORK_TASK');
        $this->addSql('ALTER TABLE service_catalog RENAME INDEX uniq_d4a860db77153098 TO UNIQ_SERVICE_CODE');
        $this->addSql('ALTER TABLE stock_movement RENAME INDEX idx_bb1bc1b55080ecde TO IDX_STOCK_MOVEMENT_WAREHOUSE');
        $this->addSql('ALTER TABLE user CHANGE active active TINYINT DEFAULT 1 NOT NULL, CHANGE email_verified email_verified TINYINT DEFAULT 0 NOT NULL, CHANGE last_login_at last_login_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE created_at created_at DATETIME DEFAULT CURRENT_TIMESTAMP NOT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE user RENAME INDEX uniq_8d93d6498c03f15c TO UNIQ_USER_EMPLOYEE');
        $this->addSql('ALTER TABLE warehouse RENAME INDEX uniq_ecb38bfc77153098 TO UNIQ_WAREHOUSE_CODE');
        $this->addSql('ALTER TABLE warranty CHANGE starts_at starts_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', CHANGE ends_at ends_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE warranty RENAME INDEX uniq_88d71cf2d3c020d1 TO UNIQ_WARRANTY_REPAIR_LINE');
    }
}
