<?php

namespace App\Controller;

use App\Entity\Customer;
use App\Entity\Vehicle;
use App\Form\CustomerType;
use App\Form\VehicleType;
use App\Service\ReportingService;
use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;
use App\Repository\CustomerRepository;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/app')]
final class WebController extends AbstractController
{
    public function __construct(private readonly Connection $db, private readonly ReportingService $reporting) {}

    #[Route('', name: 'app_home', methods: ['GET'])]
    public function home(): Response 
    { 
        return $this->redirectToRoute('app_dashboard');
    }

    #[Route('/dashboard', name: 'app_dashboard', methods: ['GET'])]
    public function dashboard(Request $request): Response
    {
        return $this->render(
            'dashboard/index.html.twig', 
            [
                'stats' => $this->reporting->dashboard($request->query->get('dateFrom'), $request->query->get('dateTo'))
            ]
        );
    }

    #[Route('/search', name: 'app_search', methods: ['GET'])]
    public function search(Request $request): Response
    {
        $q = $request->query->getString('q');
        return $this->render(
            'search/index.html.twig', 
            [
                'query' => $q, 'results' => $this->reporting->globalSearch($q)
            ]
        );
    }
/*
    #[Route('/repairs', name: 'app_repairs', methods: ['GET'])]
    public function repairs(Request $request): Response
    {
        $q = '%'.$request->query->getString('search').'%';
        $status = $request->query->getString('status');
        $sql = 'SELECT r.*, v.number registration, v.brand, v.model, CONCAT(c.firstname," ",COALESCE(c.lastname,"")) customer_name FROM repair r JOIN vehicle v ON v.id=r.vehicle_id JOIN customer c ON c.id=v.customer_id WHERE CONCAT(r.reference," ",r.status," ",v.number," ",c.firstname," ",COALESCE(c.lastname,"")) LIKE :q';
        $params = ['q' => $q]; if ($status !== '') { $sql .= ' AND r.status=:status'; $params['status'] = $status; }
        return $this->render('repair/index.html.twig', ['repairs' => $this->db->fetchAllAssociative($sql.' ORDER BY r.id DESC LIMIT 250', $params), 'search' => $request->query->getString('search'), 'status' => $status]);
    }

    #[Route('/repairs/{id}', name: 'app_repair_timeline', requirements: ['id' => '\\d+'], methods: ['GET'])]
    public function repair(int $id): Response { return $this->history('repair/timeline.html.twig', $this->reporting->repairTimeline($id)); }

    #[Route('/employees', name: 'app_employees', methods: ['GET'])]
    public function employees(Request $request): Response
    {
        $q = '%'.$request->query->getString('search').'%';
        return $this->render('employee/index.html.twig', ['employees' => $this->db->fetchAllAssociative('SELECT e.*, d.name department_name, COUNT(DISTINCT rle.id) interventions_count, COALESCE(SUM(rle.hours),0) hours_total FROM employee e LEFT JOIN department d ON d.id=e.department_id LEFT JOIN repair_line_employee rle ON rle.employee_id=e.id WHERE CONCAT(e.firstname," ",COALESCE(e.lastname,"")," ",COALESCE(e.job_function,"")) LIKE :q GROUP BY e.id ORDER BY e.id DESC LIMIT 200', ['q' => $q]), 'search' => $request->query->getString('search')]);
    }
/*
    #[Route('/billing', name: 'app_billing', methods: ['GET'])]
    public function billing(): Response { return $this->render('billing/index.html.twig', ['invoices' => $this->db->fetchAllAssociative('SELECT i.*, CONCAT(c.firstname," ",COALESCE(c.lastname,"")) customer_name, r.reference repair_reference, v.number registration FROM invoice i JOIN customer c ON c.id=i.customer_id JOIN repair r ON r.id=i.repair_id JOIN vehicle v ON v.id=r.vehicle_id ORDER BY i.invoice_date DESC'), 'payments' => $this->db->fetchAllAssociative('SELECT p.*, i.invoice_number, pm.label method FROM payment p JOIN invoice i ON i.id=p.invoice_id JOIN payment_method pm ON pm.id=p.method_id ORDER BY p.paid_at DESC LIMIT 100')]); }

    #[Route('/appointments', name: 'app_appointments', methods: ['GET'])]
    public function appointments(): Response { return $this->render('appointment/index.html.twig', ['appointments' => $this->db->fetchAllAssociative('SELECT a.*, v.number registration, CONCAT(c.firstname," ",COALESCE(c.lastname,"")) customer_name FROM appointment a JOIN vehicle v ON v.id=a.vehicle_id JOIN customer c ON c.id=a.customer_id ORDER BY a.scheduled_at DESC')]); }

    #[Route('/quotes', name: 'app_quotes', methods: ['GET'])]
    public function quotes(): Response { return $this->render('quote/index.html.twig', ['quotes' => $this->db->fetchAllAssociative('SELECT q.*, r.reference repair_reference, v.number registration, CONCAT(c.firstname," ",COALESCE(c.lastname,"")) customer_name FROM quotation q JOIN repair r ON r.id=q.repair_id JOIN vehicle v ON v.id=r.vehicle_id JOIN customer c ON c.id=v.customer_id ORDER BY q.created_at DESC')]); }
*/
    #[Route('/complaints', name: 'app_complaints', methods: ['GET'])]
    public function complaints(): Response { return $this->render('complaint/index.html.twig', ['complaints' => $this->db->fetchAllAssociative('SELECT co.*, v.number registration, CONCAT(c.firstname," ",COALESCE(c.lastname,"")) customer_name FROM complaint co JOIN customer c ON c.id=co.customer_id JOIN vehicle v ON v.id=co.vehicle_id ORDER BY co.created_at DESC')]); }

    #[Route('/rules', name: 'app_rules', methods: ['GET'])]
    public function rules(): Response { return $this->render('rules/index.html.twig'); }

    private function history(string $template, array $data): Response
    {
        if (!$data) throw $this->createNotFoundException('Ressource introuvable.');
        return $this->render($template, $data);
    }
}
