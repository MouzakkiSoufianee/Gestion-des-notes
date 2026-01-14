<?php

namespace App\Controller;

use App\Entity\Student;
use App\Repository\GradeRepository;
use App\Service\GradeCalculatorService;
use App\Service\PdfGeneratorService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * BulletinController
 * 
 * Handles student report cards (bulletins) with weighted average calculation
 * Supports both HTML view and PDF download
 */
#[IsGranted('ROLE_USER')]
class BulletinController extends AbstractController
{
    public function __construct(
        private GradeRepository $gradeRepository,
        private GradeCalculatorService $calculatorService,
        private PdfGeneratorService $pdfGenerator
    ) {
    }

    #[Route('/bulletin/{id}', name: 'app_bulletin')]
    public function show(Student $student): Response
    {
        // Get all grades for the student
        $grades = $this->gradeRepository->findByStudent($student);
        
        // Calculate weighted average
        $average = $this->calculatorService->calculateWeightedAverage($student);
        
        // Get appreciation level
        $appreciation = $average !== null ? $this->calculatorService->getAppreciation($average) : null;
        
        // Get color for display
        $color = $average !== null ? $this->calculatorService->getGradeColor($average) : '#999';

        return $this->render('bulletin/show.html.twig', [
            'student' => $student,
            'grades' => $grades,
            'average' => $average,
            'appreciation' => $appreciation,
            'color' => $color,
        ]);
    }

    #[Route('/bulletin/{id}/download', name: 'app_bulletin_download')]
    public function download(Student $student): Response
    {
        // Get all grades for the student
        $grades = $this->gradeRepository->findByStudent($student);
        
        // Calculate weighted average
        $average = $this->calculatorService->calculateWeightedAverage($student);
        
        // Get appreciation level
        $appreciation = $average !== null ? $this->calculatorService->getAppreciation($average) : null;
        
        // Get color for display
        $color = $average !== null ? $this->calculatorService->getGradeColor($average) : '#999';

        // Render HTML for PDF
        $html = $this->renderView('bulletin/pdf.html.twig', [
            'student' => $student,
            'grades' => $grades,
            'average' => $average,
            'appreciation' => $appreciation,
            'color' => $color,
        ]);

        // Generate PDF filename
        $filename = 'Bulletin_' . $student->getFirstName() . '_' . $student->getLastName() . '.pdf';

        // Generate and return PDF response
        return $this->pdfGenerator->generatePdfResponse($html, $filename);
    }
}
