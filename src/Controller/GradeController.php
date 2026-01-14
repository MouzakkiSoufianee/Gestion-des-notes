<?php

namespace App\Controller;

use App\Entity\Grade;
use App\Form\GradeType;
use App\Repository\GradeRepository;
use App\Repository\StudentRepository;
use App\Repository\SubjectRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * GradeController
 * 
 * Manages grade operations:
 * - List all grades
 * - Create new grade (assign grade to student for a subject)
 * - Edit existing grade
 * - Delete grade
 */
#[Route('/grades')]
#[IsGranted('ROLE_USER')]
class GradeController extends AbstractController
{
    /**
     * List all grades with filters
     * 
     * @route GET /grades
     */
    #[Route('/', name: 'app_grade_index', methods: ['GET'])]
    public function index(
        GradeRepository $gradeRepository,
        StudentRepository $studentRepository,
        SubjectRepository $subjectRepository
    ): Response
    {
        // Get all grades ordered by student
        $grades = $gradeRepository->createQueryBuilder('g')
            ->join('g.student', 's')
            ->join('g.subject', 'sub')
            ->orderBy('s.lastName', 'ASC')
            ->addOrderBy('s.firstName', 'ASC')
            ->addOrderBy('sub.name', 'ASC')
            ->getQuery()
            ->getResult();

        // Get students and subjects for statistics
        $students = $studentRepository->findAll();
        $subjects = $subjectRepository->findAll();

        return $this->render('grade/index.html.twig', [
            'grades' => $grades,
            'totalGrades' => count($grades),
            'totalStudents' => count($students),
            'totalSubjects' => count($subjects),
        ]);
    }

    /**
     * Create a new grade
     * 
     * @route GET|POST /grades/new
     */
    #[Route('/new', name: 'app_grade_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request, 
        EntityManagerInterface $entityManager,
        GradeRepository $gradeRepository
    ): Response
    {
        // Create a new empty grade object
        $grade = new Grade();
        
        // Create the form
        $form = $this->createForm(GradeType::class, $grade);
        
        // Handle form submission
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Check if a grade already exists for this student and subject
            $existingGrade = $gradeRepository->findOneByStudentAndSubject(
                $grade->getStudent(),
                $grade->getSubject()
            );

            if ($existingGrade) {
                $this->addFlash('error', 'Une note existe déjà pour cet étudiant dans cette matière. Veuillez la modifier au lieu d\'en créer une nouvelle.');
            } else {
                // Save the grade to database
                $entityManager->persist($grade);
                $entityManager->flush();

                // Add success message
                $this->addFlash('success', 'Note ajoutée avec succès !');

                // Redirect to the list
                return $this->redirectToRoute('app_grade_index');
            }
        }

        return $this->render('grade/new.html.twig', [
            'grade' => $grade,
            'form' => $form,
        ]);
    }

    /**
     * Show grade details
     * 
     * @route GET /grades/{id}
     */
    #[Route('/{id}', name: 'app_grade_show', methods: ['GET'])]
    public function show(Grade $grade): Response
    {
        return $this->render('grade/show.html.twig', [
            'grade' => $grade,
        ]);
    }

    /**
     * Edit an existing grade
     * 
     * @route GET|POST /grades/{id}/edit
     */
    #[Route('/{id}/edit', name: 'app_grade_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Grade $grade, EntityManagerInterface $entityManager): Response
    {
        // Create form with existing grade data
        $form = $this->createForm(GradeType::class, $grade);
        
        // Handle form submission
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Update the grade in database
            $entityManager->flush();

            // Add success message
            $this->addFlash('success', 'Note modifiée avec succès !');

            // Redirect to the list
            return $this->redirectToRoute('app_grade_index');
        }

        return $this->render('grade/edit.html.twig', [
            'grade' => $grade,
            'form' => $form,
        ]);
    }

    /**
     * Delete a grade
     * 
     * @route POST /grades/{id}
     */
    #[Route('/{id}', name: 'app_grade_delete', methods: ['POST'])]
    public function delete(Request $request, Grade $grade, EntityManagerInterface $entityManager): Response
    {
        // Check CSRF token for security
        if ($this->isCsrfTokenValid('delete'.$grade->getId(), $request->request->get('_token'))) {
            // Remove the grade from database
            $entityManager->remove($grade);
            $entityManager->flush();

            // Add success message
            $this->addFlash('success', 'Note supprimée avec succès !');
        }

        return $this->redirectToRoute('app_grade_index');
    }
}
