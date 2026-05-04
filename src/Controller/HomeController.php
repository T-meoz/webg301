<?php

namespace App\Controller;

use App\Repository\CourseRepository;
use App\Repository\DepartmentRepository;
use App\Repository\EnrollmentRepository;
use App\Repository\StudentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

use Symfony\Component\HttpFoundation\Response;

use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController

{

    #[Route('/', name: 'home')]

    public function index(StudentRepository $studentRepository, DepartmentRepository $departmentRepository, CourseRepository $courseRepository, EnrollmentRepository $enrollmentRepository): Response

    {

        return $this->render('home/index.html.twig', [

            'totalStudents' => $studentRepository->count([]),

            'totalDepartments' => $departmentRepository->count([]),

            'totalCourses' => $courseRepository->count([]),

            'totalEnrollments' => $enrollmentRepository->count([]),

        ]);

    }

    #[Route('/about', name: 'home_about')]

    public function about(): Response

    {

        return $this->render('home/about.html.twig');

    }

}
