<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20260814000100 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Extension professionnelle du garage: rendez-vous, devis, paiements, achats, stock multi-magasin, qualité, SAV, documents et audit';
    }

    public function up(Schema $schema): void
    {
        $this->addSql("ALTER TABLE invoice ADD paid_amount NUMERIC(15, 2) NOT NULL DEFAULT 0.00, ADD due_date DATE DEFAULT NULL, CHANGE status status VARCHAR(30) NOT NULL DEFAULT 'DRAFT'");
        $this->addSql('ALTER TABLE user ADD employee_id INT DEFAULT NULL, ADD active TINYINT(1) NOT NULL DEFAULT 1, ADD email_verified TINYINT(1) NOT NULL DEFAULT 0, ADD last_login_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', ADD created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_USER_EMPLOYEE ON user (employee_id)');
        $this->addSql('ALTER TABLE user ADD CONSTRAINT FK_USER_EMPLOYEE FOREIGN KEY (employee_id) REFERENCES employee (id)');
        $this->addSql('ALTER TABLE repair ADD appointment_id INT DEFAULT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_REPAIR_APPOINTMENT ON repair (appointment_id)');
        $this->addSql('ALTER TABLE repair_line ADD work_task_id INT DEFAULT NULL');
        $this->addSql('CREATE INDEX IDX_REPAIR_LINE_WORK_TASK ON repair_line (work_task_id)');
        $this->addSql('ALTER TABLE repair_line ADD CONSTRAINT FK_REPAIR_LINE_WORK_TASK FOREIGN KEY (work_task_id) REFERENCES work_task_template (id)');

        $this->addSql('CREATE TABLE appointment (id INT AUTO_INCREMENT NOT NULL, customer_id INT NOT NULL, vehicle_id INT NOT NULL, scheduled_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', reason LONGTEXT NOT NULL, status VARCHAR(30) NOT NULL, comment LONGTEXT DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_APPOINTMENT_CUSTOMER (customer_id), INDEX IDX_APPOINTMENT_VEHICLE (vehicle_id), INDEX IDX_APPOINTMENT_DATE (scheduled_at), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE appointment ADD CONSTRAINT FK_APPOINTMENT_CUSTOMER FOREIGN KEY (customer_id) REFERENCES customer (id), ADD CONSTRAINT FK_APPOINTMENT_VEHICLE FOREIGN KEY (vehicle_id) REFERENCES vehicle (id)');
        $this->addSql('ALTER TABLE repair ADD CONSTRAINT FK_REPAIR_APPOINTMENT FOREIGN KEY (appointment_id) REFERENCES appointment (id)');

        $this->addSql('CREATE TABLE diagnostic (id INT AUTO_INCREMENT NOT NULL, repair_id INT NOT NULL, employee_id INT NOT NULL, symptoms LONGTEXT NOT NULL, identified_causes LONGTEXT DEFAULT NULL, recommendations LONGTEXT DEFAULT NULL, result LONGTEXT DEFAULT NULL, diagnosed_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_DIAGNOSTIC_REPAIR (repair_id), INDEX IDX_DIAGNOSTIC_EMPLOYEE (employee_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE diagnostic ADD CONSTRAINT FK_DIAGNOSTIC_REPAIR FOREIGN KEY (repair_id) REFERENCES repair (id) ON DELETE CASCADE, ADD CONSTRAINT FK_DIAGNOSTIC_EMPLOYEE FOREIGN KEY (employee_id) REFERENCES employee (id)');

        $this->addSql('CREATE TABLE service_catalog (id INT AUTO_INCREMENT NOT NULL, code VARCHAR(50) NOT NULL, name VARCHAR(255) NOT NULL, category VARCHAR(100) DEFAULT NULL, reference_price NUMERIC(15, 2) NOT NULL, estimated_minutes INT DEFAULT NULL, active TINYINT(1) NOT NULL, UNIQUE INDEX UNIQ_SERVICE_CODE (code), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE quotation (id INT AUTO_INCREMENT NOT NULL, repair_id INT NOT NULL, created_by_id INT DEFAULT NULL, number VARCHAR(50) NOT NULL, status VARCHAR(30) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', valid_until DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', accepted_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', subtotal NUMERIC(15, 2) NOT NULL, discount NUMERIC(15, 2) NOT NULL, tax NUMERIC(15, 2) NOT NULL, total NUMERIC(15, 2) NOT NULL, UNIQUE INDEX UNIQ_QUOTATION_NUMBER (number), INDEX IDX_QUOTATION_REPAIR (repair_id), INDEX IDX_QUOTATION_EMPLOYEE (created_by_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE quotation ADD CONSTRAINT FK_QUOTATION_REPAIR FOREIGN KEY (repair_id) REFERENCES repair (id) ON DELETE CASCADE, ADD CONSTRAINT FK_QUOTATION_EMPLOYEE FOREIGN KEY (created_by_id) REFERENCES employee (id)');
        $this->addSql('CREATE TABLE quote_item (id INT AUTO_INCREMENT NOT NULL, quote_id INT NOT NULL, part_id INT DEFAULT NULL, service_id INT DEFAULT NULL, type VARCHAR(30) NOT NULL, description VARCHAR(255) NOT NULL, quantity NUMERIC(10, 2) NOT NULL, unit_price NUMERIC(15, 2) NOT NULL, total NUMERIC(15, 2) NOT NULL, INDEX IDX_QUOTE_ITEM_QUOTE (quote_id), INDEX IDX_QUOTE_ITEM_PART (part_id), INDEX IDX_QUOTE_ITEM_SERVICE (service_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE quote_item ADD CONSTRAINT FK_QUOTE_ITEM_QUOTE FOREIGN KEY (quote_id) REFERENCES quotation (id) ON DELETE CASCADE, ADD CONSTRAINT FK_QUOTE_ITEM_PART FOREIGN KEY (part_id) REFERENCES part (id), ADD CONSTRAINT FK_QUOTE_ITEM_SERVICE FOREIGN KEY (service_id) REFERENCES service_catalog (id)');

        $this->addSql('CREATE TABLE warehouse (id INT AUTO_INCREMENT NOT NULL, code VARCHAR(50) NOT NULL, name VARCHAR(150) NOT NULL, location VARCHAR(255) DEFAULT NULL, active TINYINT(1) NOT NULL, UNIQUE INDEX UNIQ_WAREHOUSE_CODE (code), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE stock_movement ADD warehouse_id INT DEFAULT NULL');
        $this->addSql('CREATE INDEX IDX_STOCK_MOVEMENT_WAREHOUSE ON stock_movement (warehouse_id)');
        $this->addSql('ALTER TABLE stock_movement ADD CONSTRAINT FK_STOCK_MOVEMENT_WAREHOUSE FOREIGN KEY (warehouse_id) REFERENCES warehouse (id)');
        $this->addSql('CREATE TABLE inventory (id INT AUTO_INCREMENT NOT NULL, part_id INT NOT NULL, warehouse_id INT NOT NULL, available_quantity NUMERIC(12, 2) NOT NULL, reserved_quantity NUMERIC(12, 2) NOT NULL, updated_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX uniq_inventory_part_warehouse (part_id, warehouse_id), INDEX IDX_INVENTORY_WAREHOUSE (warehouse_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE inventory ADD CONSTRAINT FK_INVENTORY_PART FOREIGN KEY (part_id) REFERENCES part (id) ON DELETE CASCADE, ADD CONSTRAINT FK_INVENTORY_WAREHOUSE FOREIGN KEY (warehouse_id) REFERENCES warehouse (id) ON DELETE CASCADE');

        $this->addSql('CREATE TABLE supplier (id INT AUTO_INCREMENT NOT NULL, company_name VARCHAR(180) NOT NULL, contact_name VARCHAR(150) DEFAULT NULL, phone VARCHAR(30) DEFAULT NULL, email VARCHAR(180) DEFAULT NULL, address VARCHAR(255) DEFAULT NULL, tax_number VARCHAR(50) DEFAULT NULL, stat_number VARCHAR(50) DEFAULT NULL, active TINYINT(1) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE purchase_order (id INT AUTO_INCREMENT NOT NULL, supplier_id INT NOT NULL, created_by_id INT DEFAULT NULL, number VARCHAR(50) NOT NULL, status VARCHAR(40) NOT NULL, ordered_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', expected_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', total NUMERIC(15, 2) NOT NULL, UNIQUE INDEX UNIQ_PURCHASE_NUMBER (number), INDEX IDX_PURCHASE_SUPPLIER (supplier_id), INDEX IDX_PURCHASE_EMPLOYEE (created_by_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE purchase_order ADD CONSTRAINT FK_PURCHASE_SUPPLIER FOREIGN KEY (supplier_id) REFERENCES supplier (id), ADD CONSTRAINT FK_PURCHASE_EMPLOYEE FOREIGN KEY (created_by_id) REFERENCES employee (id)');
        $this->addSql('CREATE TABLE purchase_order_item (id INT AUTO_INCREMENT NOT NULL, purchase_order_id INT NOT NULL, part_id INT NOT NULL, quantity NUMERIC(12, 2) NOT NULL, received_quantity NUMERIC(12, 2) NOT NULL, unit_price NUMERIC(15, 2) NOT NULL, total NUMERIC(15, 2) NOT NULL, INDEX IDX_PURCHASE_ITEM_ORDER (purchase_order_id), INDEX IDX_PURCHASE_ITEM_PART (part_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE purchase_order_item ADD CONSTRAINT FK_PURCHASE_ITEM_ORDER FOREIGN KEY (purchase_order_id) REFERENCES purchase_order (id) ON DELETE CASCADE, ADD CONSTRAINT FK_PURCHASE_ITEM_PART FOREIGN KEY (part_id) REFERENCES part (id)');

        $this->addSql('CREATE TABLE payment_method (id INT AUTO_INCREMENT NOT NULL, code VARCHAR(50) NOT NULL, label VARCHAR(100) NOT NULL, active TINYINT(1) NOT NULL, UNIQUE INDEX UNIQ_PAYMENT_METHOD_CODE (code), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE payment (id INT AUTO_INCREMENT NOT NULL, invoice_id INT NOT NULL, method_id INT NOT NULL, received_by_id INT DEFAULT NULL, number VARCHAR(50) NOT NULL, amount NUMERIC(15, 2) NOT NULL, transaction_reference VARCHAR(120) DEFAULT NULL, status VARCHAR(30) NOT NULL, paid_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_PAYMENT_NUMBER (number), INDEX IDX_PAYMENT_INVOICE (invoice_id), INDEX IDX_PAYMENT_METHOD (method_id), INDEX IDX_PAYMENT_EMPLOYEE (received_by_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE payment ADD CONSTRAINT FK_PAYMENT_INVOICE FOREIGN KEY (invoice_id) REFERENCES invoice (id) ON DELETE CASCADE, ADD CONSTRAINT FK_PAYMENT_METHOD FOREIGN KEY (method_id) REFERENCES payment_method (id), ADD CONSTRAINT FK_PAYMENT_EMPLOYEE FOREIGN KEY (received_by_id) REFERENCES employee (id)');

        $this->addSql('CREATE TABLE quality_control (id INT AUTO_INCREMENT NOT NULL, repair_id INT NOT NULL, controller_id INT NOT NULL, compliant TINYINT(1) NOT NULL, road_test TINYINT(1) NOT NULL, anomalies LONGTEXT DEFAULT NULL, corrective_actions LONGTEXT DEFAULT NULL, controlled_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_QUALITY_REPAIR (repair_id), INDEX IDX_QUALITY_EMPLOYEE (controller_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE quality_control ADD CONSTRAINT FK_QUALITY_REPAIR FOREIGN KEY (repair_id) REFERENCES repair (id) ON DELETE CASCADE, ADD CONSTRAINT FK_QUALITY_EMPLOYEE FOREIGN KEY (controller_id) REFERENCES employee (id)');
        $this->addSql('CREATE TABLE delivery (id INT AUTO_INCREMENT NOT NULL, repair_id INT NOT NULL, delivered_by_id INT DEFAULT NULL, delivered_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', exit_mileage INT DEFAULT NULL, recipient_name VARCHAR(180) NOT NULL, comment LONGTEXT DEFAULT NULL, customer_satisfied TINYINT(1) DEFAULT NULL, UNIQUE INDEX UNIQ_DELIVERY_REPAIR (repair_id), INDEX IDX_DELIVERY_EMPLOYEE (delivered_by_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE delivery ADD CONSTRAINT FK_DELIVERY_REPAIR FOREIGN KEY (repair_id) REFERENCES repair (id) ON DELETE CASCADE, ADD CONSTRAINT FK_DELIVERY_EMPLOYEE FOREIGN KEY (delivered_by_id) REFERENCES employee (id)');

        $this->addSql('CREATE TABLE warranty (id INT AUTO_INCREMENT NOT NULL, repair_line_id INT NOT NULL, starts_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', ends_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', mileage_limit INT DEFAULT NULL, conditions LONGTEXT DEFAULT NULL, active TINYINT(1) NOT NULL, UNIQUE INDEX UNIQ_WARRANTY_REPAIR_LINE (repair_line_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE warranty ADD CONSTRAINT FK_WARRANTY_REPAIR_LINE FOREIGN KEY (repair_line_id) REFERENCES repair_line (id) ON DELETE CASCADE');
        $this->addSql('CREATE TABLE complaint (id INT AUTO_INCREMENT NOT NULL, customer_id INT NOT NULL, vehicle_id INT NOT NULL, repair_id INT DEFAULT NULL, warranty_id INT DEFAULT NULL, number VARCHAR(50) NOT NULL, reason VARCHAR(255) NOT NULL, description LONGTEXT NOT NULL, status VARCHAR(30) NOT NULL, resolution LONGTEXT DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', resolved_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_COMPLAINT_NUMBER (number), INDEX IDX_COMPLAINT_CUSTOMER (customer_id), INDEX IDX_COMPLAINT_VEHICLE (vehicle_id), INDEX IDX_COMPLAINT_REPAIR (repair_id), INDEX IDX_COMPLAINT_WARRANTY (warranty_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE complaint ADD CONSTRAINT FK_COMPLAINT_CUSTOMER FOREIGN KEY (customer_id) REFERENCES customer (id), ADD CONSTRAINT FK_COMPLAINT_VEHICLE FOREIGN KEY (vehicle_id) REFERENCES vehicle (id), ADD CONSTRAINT FK_COMPLAINT_REPAIR FOREIGN KEY (repair_id) REFERENCES repair (id), ADD CONSTRAINT FK_COMPLAINT_WARRANTY FOREIGN KEY (warranty_id) REFERENCES warranty (id)');

        $this->addSql('CREATE TABLE document (id INT AUTO_INCREMENT NOT NULL, customer_id INT DEFAULT NULL, vehicle_id INT DEFAULT NULL, repair_id INT DEFAULT NULL, uploaded_by_id INT DEFAULT NULL, name VARCHAR(255) NOT NULL, document_type VARCHAR(80) NOT NULL, path VARCHAR(500) NOT NULL, mime_type VARCHAR(120) DEFAULT NULL, size INT DEFAULT NULL, description LONGTEXT DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_DOCUMENT_CUSTOMER (customer_id), INDEX IDX_DOCUMENT_VEHICLE (vehicle_id), INDEX IDX_DOCUMENT_REPAIR (repair_id), INDEX IDX_DOCUMENT_USER (uploaded_by_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE document ADD CONSTRAINT FK_DOCUMENT_CUSTOMER FOREIGN KEY (customer_id) REFERENCES customer (id), ADD CONSTRAINT FK_DOCUMENT_VEHICLE FOREIGN KEY (vehicle_id) REFERENCES vehicle (id), ADD CONSTRAINT FK_DOCUMENT_REPAIR FOREIGN KEY (repair_id) REFERENCES repair (id), ADD CONSTRAINT FK_DOCUMENT_USER FOREIGN KEY (uploaded_by_id) REFERENCES user (id)');
        $this->addSql('CREATE TABLE audit_log (id INT AUTO_INCREMENT NOT NULL, user_id INT DEFAULT NULL, action VARCHAR(100) NOT NULL, resource_type VARCHAR(120) NOT NULL, resource_id VARCHAR(80) NOT NULL, old_value JSON DEFAULT NULL, new_value JSON DEFAULT NULL, ip_address VARCHAR(45) DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_AUDIT_USER (user_id), INDEX idx_audit_resource (resource_type, resource_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE audit_log ADD CONSTRAINT FK_AUDIT_USER FOREIGN KEY (user_id) REFERENCES user (id)');

        $this->addSql("INSERT INTO payment_method (code, label, active) VALUES ('CASH', 'Espèces', 1), ('BANK_TRANSFER', 'Virement bancaire', 1), ('ORANGE_MONEY', 'Orange Money', 1), ('MVOLA', 'MVola', 1), ('AIRTEL_MONEY', 'Airtel Money', 1)");
        $this->addSql("INSERT INTO warehouse (code, name, location, active) VALUES ('MAIN', 'Magasin principal', 'Garage', 1)");
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE repair DROP FOREIGN KEY FK_REPAIR_APPOINTMENT');
        $this->addSql('ALTER TABLE repair_line DROP FOREIGN KEY FK_REPAIR_LINE_WORK_TASK');
        $this->addSql('ALTER TABLE user DROP FOREIGN KEY FK_USER_EMPLOYEE');
        $this->addSql('ALTER TABLE stock_movement DROP FOREIGN KEY FK_STOCK_MOVEMENT_WAREHOUSE');
        foreach (['audit_log','document','complaint','warranty','delivery','quality_control','payment','payment_method','purchase_order_item','purchase_order','supplier','inventory','warehouse','quote_item','quotation','service_catalog','diagnostic','appointment'] as $table) {
            $this->addSql('DROP TABLE '.$table);
        }
        $this->addSql('ALTER TABLE repair DROP appointment_id');
        $this->addSql('ALTER TABLE repair_line DROP work_task_id');
        $this->addSql('ALTER TABLE stock_movement DROP warehouse_id');
        $this->addSql('ALTER TABLE invoice DROP paid_amount, DROP due_date, CHANGE status status VARCHAR(50) DEFAULT NULL');
        $this->addSql('ALTER TABLE user DROP employee_id, DROP active, DROP email_verified, DROP last_login_at, DROP created_at');
    }
}
