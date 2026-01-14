<?php

namespace App\Controller;

use App\Entity\Student;
use App\Form\StudentType;
use App\Repository\StudentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * StudentController
 * 
 * Manages CRUD operations for students:
 * - List all students
 * - Create new student
 * - Edit existing student
 * - Delete student
 */
#[Route('/students')]
#[IsGranted('ROLE_USER')]
class StudentController extends AbstractController
{
    /**
     * List all students
     * 
     * @route GET /students
     */
    #[Route('/', name: 'app_student_index', methods: ['GET'])]
    public function index(StudentRepository $studentRepository): Response
    {
        // Get all students ordered by last name
        $students = $studentRepository->findAllOrdered();

        return $this->render('student/index.html.twig', [
            'students' => $students,
        ]);
    }

    /**
     * Create a new student
     * 
     * @route GET|POST /students/new
     */
    #[Route('/new', name: 'app_student_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Create a new empty student object
        $student = new Student();
        
        // Create the form
        $form = $this->createForm(StudentType::class, $student);
        
        // Handle form submission
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Save the student to database
            $entityManager->persist($student);
            $entityManager->flush();

            // Add success message
            $this->addFlash('success', 'Étudiant ajouté avec succès !');

            // Redirect to the list
            return $this->redirectToRoute('app_student_index');
        }

        return $this->render('student/new.html.twig', [
            'student' => $student,
            'form' => $form,
        ]);
    }

    /**
     * Show student details
     * 
     * @route GET /students/{id}
     */
    #[Route('/{id}', name: 'app_student_show', methods: ['GET'])]
    public function show(Student $student): Response
    {
        return $this->render('student/show.html.twig', [
            'student' => $student,
        ]);
    }

    /**
     * Edit an existing student
     * 
     * @route GET|POST /students/{id}/edit
     */
    #[Route('/{id}/edit', name: 'app_student_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Student $student, EntityManagerInterface $entityManager): Response
    {
        // Create form with existing student data
        $form = $this->createForm(StudentType::class, $student);
        
        // Handle form submission
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Update the student in database
            $entityManager->flush();

            // Add success message
            $this->addFlash('success', 'Étudiant modifié avec succès !');

            // Redirect to the list
            return $this->redirectToRoute('app_student_index');
        }

        return $this->render('student/edit.html.twig', [
            'student' => $student,
            'form' => $form,
        ]);
    }

    /**
     * Delete a student
     * 
     * @route POST /students/{id}
     */
    #[Route('/{id}', name: 'app_student_delete', methods: ['POST'])]
    public function delete(Request $request, Student $student, EntityManagerInterface $entityManager): Response
    {
        // Check CSRF token for security
        if ($this->isCsrfTokenValid('delete'.$student->getId(), $request->request->get('_token'))) {
            // Remove the student from database
            // Grades will be deleted automatically (CASCADE)
            $entityManager->remove($student);
            $entityManager->flush();

            // Add success message
            $this->addFlash('success', 'Étudiant supprimé avec succès !');
        }

        return $this->redirectToRoute('app_student_index');
    }
}
