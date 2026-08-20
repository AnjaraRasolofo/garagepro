<?php
namespace App\Controller\App;
use App\Entity\Employee;
use App\Form\EmployeeType;
use App\Repository\EmployeeRepository;
use App\Service\ReportingService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
#[Route('/employees')]
final class AppEmployeeController extends AbstractController
{
    #[Route('', name:'app_employees', methods:['GET'])]
    public function index(Request $r, EmployeeRepository $repo): Response { $s=trim($r->query->getString('search')); return $this->render('employee/index.html.twig',['employees'=>$repo->findActiveWithCounters($s),'search'=>$s]); }
    #[Route('/new', name:'app_employee_new', methods:['GET','POST'])]
    public function new(Request $r, EntityManagerInterface $em): Response { $e=new Employee(); $f=$this->createForm(EmployeeType::class,$e); $f->handleRequest($r); if($f->isSubmitted()&&$f->isValid()){ $em->persist($e);$em->flush();$this->addFlash('success','Employé ajouté avec succès.');return $this->redirectToRoute('app_employees'); } return $this->render('employee/new.html.twig',['employee'=>$e,'employeeForm'=>$f]); }
    #[Route('/archives', name:'app_employee_archives', methods:['GET'])]
    public function archives(EmployeeRepository $repo): Response { return $this->render('employee/archives.html.twig',['employees'=>$repo->findArchived()]); }
    #[Route('/{id}/edit', name:'app_employee_edit', requirements:['id'=>'\\d+'], methods:['GET','POST'])]
    public function edit(Employee $e, Request $r, EntityManagerInterface $em): Response { if($e->isArchived()) throw $this->createNotFoundException('Cet employé est archivé.'); $f=$this->createForm(EmployeeType::class,$e);$f->handleRequest($r);if($f->isSubmitted()&&$f->isValid()){ $em->flush();$this->addFlash('success','Fiche employé mise à jour.');return $this->redirectToRoute('app_employees'); }return $this->render('employee/edit.html.twig',['employee'=>$e,'employeeForm'=>$f]); }
    #[Route('/{id}/archive', name:'app_employee_archive', requirements:['id'=>'\\d+'], methods:['POST'])]
    public function archive(Employee $e, Request $r, EntityManagerInterface $em): Response { if(!$this->isCsrfTokenValid('archive-employee-'.$e->getId(),$r->request->getString('_token'))) throw $this->createAccessDeniedException(); $e->archive();$em->flush();$this->addFlash('success','Employé archivé sans suppression définitive.');return $this->redirectToRoute('app_employees'); }
    #[Route('/{id}/restore', name:'app_employee_restore', requirements:['id'=>'\\d+'], methods:['POST'])]
    public function restore(Employee $e, Request $r, EntityManagerInterface $em): Response { if(!$this->isCsrfTokenValid('restore-employee-'.$e->getId(),$r->request->getString('_token'))) throw $this->createAccessDeniedException();$e->restore();$em->flush();$this->addFlash('success','Employé restauré.');return $this->redirectToRoute('app_employee_archives'); }
    #[Route('/{id}', name:'app_employee_history', requirements:['id'=>'\\d+'], methods:['GET'])]
    public function history(Employee $e, Request $r, ReportingService $reporting): Response { $data=$reporting->employeeHistory((int)$e->getId(),$r->query->get('dateFrom'),$r->query->get('dateTo'));if(!$data) throw $this->createNotFoundException();$data['employeeEntity']=$e;return $this->render('employee/history.html.twig',$data); }
}
