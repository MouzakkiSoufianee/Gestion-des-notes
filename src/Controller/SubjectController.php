<?php

namespace App\Controller;

use App\Entity\Subject;
use App\Form\SubjectType;
use App\Repository\SubjectRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * SubjectController
 * 
 * Manages CRUD operations for subjects (matières):
 * - List all subjects
 * - Create new subject
 * - Edit existing subject
 * - Delete subject
 */
#[Route('/subjects')]
#[IsGranted('ROLE_USER')]
class SubjectController extends AbstractController
{
    /**
     * List all subjects
     * 
     * @route GET /subjects
     */
    #[Route('/', name: 'app_subject_index', methods: ['GET'])]
    public function index(SubjectRepository $subjectRepository): Response
    {
        // Get all subjects ordered by name
        $subjects = $subjectRepository->findAllOrdered();

        return $this->render('subject/index.html.twig', [
            'subjects' => $subjects,
        ]);
    }

    /**
     * Create a new subject
     * 
     * @route GET|POST /subjects/new
     */
    #[Route('/new', name: 'app_subject_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Create a new empty subject object
        $subject = new Subject();
        
        // Create the form
        $form = $this->createForm(SubjectType::class, $subject);
        
        // Handle form submission
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Save the subject to database
            $entityManager->persist($subject);
            $entityManager->flush();

            // Add success message
            $this->addFlash('success', 'Matière ajoutée avec succès !');

            // Redirect to the list
            return $this->redirectToRoute('app_subject_index');
        }

        return $this->render('subject/new.html.twig', [
            'subject' => $subject,
            'form' => $form,
        ]);
    }

    /**
     * Show subject details
     * 
     * @route GET /subjects/{id}
     */
    #[Route('/{id}', name: 'app_subject_show', methods: ['GET'])]
    public function show(Subject $subject): Response
    {
        return $this->render('subject/show.html.twig', [
            'subject' => $subject,
        ]);
    }

    /**
     * Edit an existing subject
     * 
     * @route GET|POST /subjects/{id}/edit
     */
    #[Route('/{id}/edit', name: 'app_subject_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Subject $subject, EntityManagerInterface $entityManager): Response
    {
        // Create form with existing subject data
        $form = $this->createForm(SubjectType::class, $subject);
        
        // Handle form submission
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Update the subject in database
            $entityManager->flush();

            // Add success message
            $this->addFlash('success', 'Matière modifiée avec succès !');

            // Redirect to the list
            return $this->redirectToRoute('app_subject_index');
        }

        return $this->render('subject/edit.html.twig', [
            'subject' => $subject,
            'form' => $form,
        ]);
    }

    /**
     * Delete a subject
     * 
     * @route POST /subjects/{id}
     */
    #[Route('/{id}', name: 'app_subject_delete', methods: ['POST'])]
    public function delete(Request $request, Subject $subject, EntityManagerInterface $entityManager): Response
    {
        // Check CSRF token for security
        if ($this->isCsrfTokenValid('delete'.$subject->getId(), $request->request->get('_token'))) {
            // Remove the subject from database
            // Grades will be deleted automatically (CASCADE)
            $entityManager->remove($subject);
            $entityManager->flush();

            // Add success message
            $this->addFlash('success', 'Matière supprimée avec succès !');
        }

        return $this->redirectToRoute('app_subject_index');
    }
}
