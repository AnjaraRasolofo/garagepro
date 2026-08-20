<?php

namespace App\Service;

use Doctrine\DBAL\Connection;

final class ReportingService
{
    public function __construct(private readonly Connection $connection)
    {
    }

    public function globalSearch(string $query, int $limit = 8): array
    {
        $q = '%'.mb_strtolower(trim($query)).'%';
        if ($q === '%%') return [];
        $limit = max(1, min(25, $limit));

        return [
            'customers' => $this->connection->fetchAllAssociative(
                'SELECT c.id, CONCAT(c.firstname, " ", COALESCE(c.lastname, "")) label, c.phone secondary FROM customer c WHERE LOWER(CONCAT(c.firstname, " ", COALESCE(c.lastname, ""), " ", COALESCE(c.phone, ""), " ", COALESCE(c.email, ""))) LIKE :q ORDER BY c.firstname LIMIT '.$limit,
                ['q' => $q]
            ),
            'vehicles' => $this->connection->fetchAllAssociative(
                'SELECT v.id, CONCAT(v.number, " · ", v.brand, " ", v.model) label, CONCAT(c.firstname, " ", COALESCE(c.lastname, "")) secondary FROM vehicle v JOIN customer c ON c.id=v.customer_id WHERE LOWER(CONCAT(v.number, " ", v.brand, " ", v.model, " ", COALESCE(v.vin, ""))) LIKE :q ORDER BY v.number LIMIT '.$limit,
                ['q' => $q]
            ),
            'repairs' => $this->connection->fetchAllAssociative(
                'SELECT r.id, CONCAT(r.reference, " · ", v.number) label, r.status secondary FROM repair r JOIN vehicle v ON v.id=r.vehicle_id WHERE LOWER(CONCAT(r.reference, " ", r.status, " ", COALESCE(r.notes, ""), " ", v.number)) LIKE :q ORDER BY r.id DESC LIMIT '.$limit,
                ['q' => $q]
            ),
            'parts' => $this->connection->fetchAllAssociative(
                'SELECT p.id, CONCAT(COALESCE(p.reference, "—"), " · ", p.name) label, CONCAT("Stock: ", p.quantity) secondary FROM part p WHERE LOWER(CONCAT(COALESCE(p.reference, ""), " ", p.name, " ", COALESCE(p.description, ""))) LIKE :q ORDER BY p.name LIMIT '.$limit,
                ['q' => $q]
            ),
            'invoices' => $this->connection->fetchAllAssociative(
                'SELECT i.id, CONCAT(i.invoice_number, " · ", FORMAT(i.total, 0), " Ar") label, i.status secondary FROM invoice i WHERE LOWER(CONCAT(COALESCE(i.invoice_number, ""), " ", i.status)) LIKE :q ORDER BY i.id DESC LIMIT '.$limit,
                ['q' => $q]
            ),
            'employees' => $this->connection->fetchAllAssociative(
                'SELECT e.id, CONCAT(e.firstname, " ", COALESCE(e.lastname, "")) label, COALESCE(e.job_function, "Employé") secondary FROM employee e WHERE LOWER(CONCAT(e.firstname, " ", COALESCE(e.lastname, ""), " ", COALESCE(e.job_function, ""), " ", COALESCE(e.number, ""))) LIKE :q ORDER BY e.firstname LIMIT '.$limit,
                ['q' => $q]
            ),
            'suppliers' => $this->connection->fetchAllAssociative(
                'SELECT s.id, s.company_name label, CONCAT(COALESCE(s.contact_name, ""), " · ", COALESCE(s.phone, "")) secondary FROM supplier s WHERE LOWER(CONCAT(s.company_name, " ", COALESCE(s.contact_name, ""), " ", COALESCE(s.phone, ""))) LIKE :q ORDER BY s.company_name LIMIT '.$limit,
                ['q' => $q]
            ),
        ];
    }

    public function customerHistory(int $customerId): array
    {
        $customer = $this->connection->fetchAssociative('SELECT * FROM customer WHERE id=:id', ['id' => $customerId]);
        if (!$customer) return [];
        return [
            'customer' => $customer,
            'vehicles' => $this->connection->fetchAllAssociative('SELECT * FROM vehicle WHERE customer_id=:id ORDER BY id DESC', ['id' => $customerId]),
            'repairs' => $this->connection->fetchAllAssociative('SELECT r.*, v.number registration, v.brand, v.model FROM repair r JOIN vehicle v ON v.id=r.vehicle_id WHERE v.customer_id=:id ORDER BY r.date DESC, r.id DESC', ['id' => $customerId]),
            'quotes' => $this->connection->fetchAllAssociative('SELECT q.*, r.reference repair_reference FROM quotation q JOIN repair r ON r.id=q.repair_id JOIN vehicle v ON v.id=r.vehicle_id WHERE v.customer_id=:id ORDER BY q.created_at DESC', ['id' => $customerId]),
            'invoices' => $this->connection->fetchAllAssociative('SELECT i.*, r.reference repair_reference FROM invoice i JOIN repair r ON r.id=i.repair_id JOIN vehicle v ON v.id=r.vehicle_id WHERE v.customer_id=:id ORDER BY i.invoice_date DESC', ['id' => $customerId]),
            'payments' => $this->connection->fetchAllAssociative('SELECT p.*, i.invoice_number, pm.label method FROM payment p JOIN invoice i ON i.id=p.invoice_id JOIN payment_method pm ON pm.id=p.method_id WHERE i.customer_id=:id ORDER BY p.paid_at DESC', ['id' => $customerId]),
        ];
    }

    public function vehicleHistory(int $vehicleId): array
    {
        $vehicle = $this->connection->fetchAssociative('SELECT v.*, CONCAT(c.firstname, " ", COALESCE(c.lastname, "")) customer_name, c.phone customer_phone FROM vehicle v JOIN customer c ON c.id=v.customer_id WHERE v.id=:id', ['id' => $vehicleId]);
        if (!$vehicle) return [];
        return [
            'vehicle' => $vehicle,
            'appointments' => $this->connection->fetchAllAssociative('SELECT * FROM appointment WHERE vehicle_id=:id ORDER BY scheduled_at DESC', ['id' => $vehicleId]),
            'repairs' => $this->connection->fetchAllAssociative('SELECT * FROM repair WHERE vehicle_id=:id ORDER BY date DESC, id DESC', ['id' => $vehicleId]),
            'diagnostics' => $this->connection->fetchAllAssociative('SELECT d.*, r.reference repair_reference, CONCAT(e.firstname, " ", COALESCE(e.lastname, "")) employee_name FROM diagnostic d JOIN repair r ON r.id=d.repair_id JOIN employee e ON e.id=d.employee_id WHERE r.vehicle_id=:id ORDER BY d.diagnosed_at DESC', ['id' => $vehicleId]),
            'parts' => $this->connection->fetchAllAssociative('SELECT r.reference repair_reference, p.reference, p.name, rlp.quantity, rlp.unit_price, r.date FROM repair_line_part rlp JOIN repair_line rl ON rl.id=rlp.repair_line_id JOIN repair r ON r.id=rl.repair_id JOIN part p ON p.id=rlp.part_id WHERE r.vehicle_id=:id ORDER BY r.date DESC', ['id' => $vehicleId]),
            'invoices' => $this->connection->fetchAllAssociative('SELECT i.* FROM invoice i JOIN repair r ON r.id=i.repair_id WHERE r.vehicle_id=:id ORDER BY i.invoice_date DESC', ['id' => $vehicleId]),
        ];
    }

    public function employeeHistory(int $employeeId, ?string $dateFrom = null, ?string $dateTo = null): array
    {
        $employee = $this->connection->fetchAssociative('SELECT e.*, d.name department_name FROM employee e LEFT JOIN department d ON d.id=e.department_id WHERE e.id=:id', ['id' => $employeeId]);
        if (!$employee) return [];
        $where = 'rle.employee_id=:id'; $params = ['id' => $employeeId];
        if ($dateFrom) { $where .= ' AND r.date>=:dateFrom'; $params['dateFrom'] = $dateFrom; }
        if ($dateTo) { $where .= ' AND r.date<=:dateTo'; $params['dateTo'] = $dateTo; }
        $interventions = $this->connection->fetchAllAssociative('SELECT r.id repair_id, r.reference, r.date, r.status, v.number registration, rl.title, rle.role, rle.hours, rle.cost, rle.total FROM repair_line_employee rle JOIN repair_line rl ON rl.id=rle.repair_line_id JOIN repair r ON r.id=rl.repair_id JOIN vehicle v ON v.id=r.vehicle_id WHERE '.$where.' ORDER BY r.date DESC', $params);
        return [
            'employee' => $employee,
            'interventions' => $interventions,
            'stats' => [
                'interventions' => count($interventions),
                'hours' => array_sum(array_map(fn ($x) => (float) ($x['hours'] ?? 0), $interventions)),
                'laborTotal' => array_sum(array_map(fn ($x) => (float) ($x['total'] ?? $x['cost'] ?? 0), $interventions)),
                'completed' => count(array_filter($interventions, fn ($x) => $x['status'] === 'completed')),
            ],
        ];
    }

    public function repairTimeline(int $repairId): array
    {
        $repair = $this->connection->fetchAssociative('SELECT r.*, v.number registration, v.brand, v.model, CONCAT(c.firstname, " ", COALESCE(c.lastname, "")) customer_name FROM repair r JOIN vehicle v ON v.id=r.vehicle_id JOIN customer c ON c.id=v.customer_id WHERE r.id=:id', ['id' => $repairId]);
        if (!$repair) return [];
        return [
            'repair' => $repair,
            'diagnostics' => $this->connection->fetchAllAssociative('SELECT d.*, CONCAT(e.firstname, " ", COALESCE(e.lastname, "")) employee_name FROM diagnostic d JOIN employee e ON e.id=d.employee_id WHERE d.repair_id=:id ORDER BY d.diagnosed_at', ['id' => $repairId]),
            'quotes' => $this->connection->fetchAllAssociative('SELECT * FROM quotation WHERE repair_id=:id ORDER BY created_at', ['id' => $repairId]),
            'interventions' => $this->connection->fetchAllAssociative('SELECT rl.*, GROUP_CONCAT(DISTINCT CONCAT(e.firstname, " ", COALESCE(e.lastname, "")) SEPARATOR ", ") employees FROM repair_line rl LEFT JOIN repair_line_employee rle ON rle.repair_line_id=rl.id LEFT JOIN employee e ON e.id=rle.employee_id WHERE rl.repair_id=:id GROUP BY rl.id ORDER BY rl.id', ['id' => $repairId]),
            'parts' => $this->connection->fetchAllAssociative('SELECT p.reference, p.name, rlp.quantity, rlp.unit_price, rlp.total FROM repair_line_part rlp JOIN repair_line rl ON rl.id=rlp.repair_line_id JOIN part p ON p.id=rlp.part_id WHERE rl.repair_id=:id ORDER BY rlp.id', ['id' => $repairId]),
            'invoice' => $this->connection->fetchAssociative('SELECT * FROM invoice WHERE repair_id=:id', ['id' => $repairId]) ?: null,
            'payments' => $this->connection->fetchAllAssociative('SELECT p.*, pm.label method FROM payment p JOIN invoice i ON i.id=p.invoice_id JOIN payment_method pm ON pm.id=p.method_id WHERE i.repair_id=:id ORDER BY p.paid_at', ['id' => $repairId]),
            'qualityControl' => $this->connection->fetchAssociative('SELECT qc.*, CONCAT(e.firstname, " ", COALESCE(e.lastname, "")) controller_name FROM quality_control qc JOIN employee e ON e.id=qc.controller_id WHERE qc.repair_id=:id', ['id' => $repairId]) ?: null,
            'delivery' => $this->connection->fetchAssociative('SELECT * FROM delivery WHERE repair_id=:id', ['id' => $repairId]) ?: null,
        ];
    }

    public function stockHistory(array $filters): array
    {
        $where = ['1=1']; $params = [];
        foreach (['partId' => 'sm.part_id', 'warehouseId' => 'sm.warehouse_id', 'type' => 'sm.type'] as $key => $column) {
            if (!empty($filters[$key])) { $where[] = $column.'=:'.$key; $params[$key] = $filters[$key]; }
        }
        if (!empty($filters['dateFrom'])) { $where[] = 'sm.movement_date>=:dateFrom'; $params['dateFrom'] = $filters['dateFrom']; }
        if (!empty($filters['dateTo'])) { $where[] = 'sm.movement_date<=:dateTo'; $params['dateTo'] = $filters['dateTo']; }
        return $this->connection->fetchAllAssociative('SELECT sm.*, p.reference, p.name part_name, w.name warehouse_name, CONCAT(e.firstname, " ", COALESCE(e.lastname, "")) employee_name FROM stock_movement sm JOIN part p ON p.id=sm.part_id LEFT JOIN warehouse w ON w.id=sm.warehouse_id LEFT JOIN employee e ON e.id=sm.created_by_id WHERE '.implode(' AND ', $where).' ORDER BY sm.movement_date DESC, sm.id DESC LIMIT 500', $params);
    }

    public function dashboard(?string $dateFrom = null, ?string $dateTo = null): array
    {
        $paymentWhere = "p.status='VALIDATED'"; $repairWhere = '1=1'; $params = [];
        if ($dateFrom) { $paymentWhere .= ' AND DATE(p.paid_at)>=:dateFrom'; $repairWhere .= ' AND r.date>=:dateFrom'; $params['dateFrom'] = $dateFrom; }
        if ($dateTo) { $paymentWhere .= ' AND DATE(p.paid_at)<=:dateTo'; $repairWhere .= ' AND r.date<=:dateTo'; $params['dateTo'] = $dateTo; }
        return [
            'clients' => (int) $this->connection->fetchOne('SELECT COUNT(*) FROM customer'),
            'vehicles' => (int) $this->connection->fetchOne('SELECT COUNT(*) FROM vehicle'),
            'openRepairs' => (int) $this->connection->fetchOne("SELECT COUNT(*) FROM repair r WHERE $repairWhere AND r.status NOT IN ('completed','delivered','cancelled')", $params),
            'completedRepairs' => (int) $this->connection->fetchOne("SELECT COUNT(*) FROM repair r WHERE $repairWhere AND r.status='completed'", $params),
            'revenue' => (float) $this->connection->fetchOne("SELECT COALESCE(SUM(p.amount),0) FROM payment p WHERE $paymentWhere", $params),
            'outstanding' => (float) $this->connection->fetchOne("SELECT COALESCE(SUM(i.total-i.paid_amount),0) FROM invoice i WHERE i.status NOT IN ('PAID','CANCELLED')"),
            'lowStock' => (int) $this->connection->fetchOne('SELECT COUNT(*) FROM part WHERE quantity<=COALESCE(min_quantity,0)'),
            'appointmentsToday' => (int) $this->connection->fetchOne('SELECT COUNT(*) FROM appointment WHERE DATE(scheduled_at)=CURRENT_DATE'),
            'recentRepairs' => $this->connection->fetchAllAssociative('SELECT r.id, r.reference, r.status, r.date, v.number registration, v.brand, v.model, CONCAT(c.firstname, " ", COALESCE(c.lastname, "")) customer_name FROM repair r JOIN vehicle v ON v.id=r.vehicle_id JOIN customer c ON c.id=v.customer_id ORDER BY r.id DESC LIMIT 8'),
            'stockAlerts' => $this->connection->fetchAllAssociative('SELECT id, reference, name, quantity, min_quantity FROM part WHERE quantity<=COALESCE(min_quantity,0) ORDER BY quantity ASC LIMIT 8'),
            'repairsByStatus' => $this->connection->fetchAllAssociative('SELECT status, COUNT(*) total FROM repair GROUP BY status ORDER BY total DESC'),
            'revenueByMonth' => $this->connection->fetchAllAssociative("SELECT DATE_FORMAT(paid_at, '%Y-%m') period, SUM(amount) total FROM payment WHERE status='VALIDATED' AND paid_at>=DATE_SUB(CURRENT_DATE, INTERVAL 11 MONTH) GROUP BY period ORDER BY period"),
            'stockByWarehouse' => $this->connection->fetchAllAssociative('SELECT w.name warehouse, COUNT(i.id) references_count, COALESCE(SUM(i.available_quantity),0) quantity FROM warehouse w LEFT JOIN inventory i ON i.warehouse_id=w.id GROUP BY w.id ORDER BY w.name'),
            'topEmployees' => $this->connection->fetchAllAssociative('SELECT e.id, CONCAT(e.firstname, " ", COALESCE(e.lastname, "")) employee_name, COUNT(rle.id) interventions, COALESCE(SUM(rle.hours),0) hours FROM employee e JOIN repair_line_employee rle ON rle.employee_id=e.id GROUP BY e.id ORDER BY interventions DESC LIMIT 5'),
            'topParts' => $this->connection->fetchAllAssociative('SELECT p.name, p.reference, COALESCE(SUM(rlp.quantity),0) quantity FROM part p JOIN repair_line_part rlp ON rlp.part_id=p.id GROUP BY p.id ORDER BY quantity DESC LIMIT 5'),
        ];
    }
}
