<?php

namespace App\Controller;

use App\Entity\Student;
use App\Form\StudentType;
use App\Repository\StudentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/student')]
class StudentController extends AbstractController
{
    /**
     * List all students
     */
    #[Route('s', name: 'student_index', methods: ['GET'])]
    public function index(StudentRepository $studentRepository): Response
    {
        $students = $studentRepository->findBy([], ['id' => 'ASC']);

        return $this->render('student/index.html.twig', [
            'students' => $students,
        ]);
    }

    /**
     * Create a new student
     */
    #[Route('/new', name: 'student_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $student = new Student();
        $form = $this->createForm(StudentType::class, $student);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Lưu sinh viên vào database
            $entityManager->persist($student);
            $entityManager->flush();

            // Thêm thông báo thành công
            $this->addFlash('success', sprintf(
                'Student "%s %s" has been created successfully!',
                $student->getFirstName(),
                $student->getLastName()
            ));

            // Chuyển hướng đến trang chi tiết
            return $this->redirectToRoute('student_show', ['id' => $student->getId()]);
        }

        return $this->render('student/new.html.twig', [
            'student' => $student,
            'form' => $form,
        ]);
    }

    /**
     * Show a single student's details
     */
    #[Route('/{id}', name: 'student_show', methods: ['GET'])]
    public function show(Student $student): Response
    {
        return $this->render('student/show.html.twig', [
            'student' => $student,
        ]);
    }

    /**
     * Edit an existing student
     */
    #[Route('/{id}/edit', name: 'student_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Student $student, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(StudentType::class, $student);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Không cần persist vì sinh viên đã tồn tại
            $entityManager->flush();

            $this->addFlash('success', sprintf(
                'Student "%s %s" has been updated successfully!',
                $student->getFirstName(),
                $student->getLastName()
            ));

            return $this->redirectToRoute('student_show', ['id' => $student->getId()]);
        }

        return $this->render('student/edit.html.twig', [
            'student' => $student,
            'form' => $form,
        ]);
    }

    /**
     * Delete a student
     */
    #[Route('/{id}', name: 'student_delete', methods: ['POST'])]
    public function delete(Request $request, Student $student, EntityManagerInterface $entityManager): Response
    {
        // Xác thực token CSRF để bảo mật
        if ($this->isCsrfTokenValid('delete'.$student->getId(), $request->request->get('_token'))) {
            $studentName = $student->getFirstName() . ' ' . $student->getLastName();
            
            // Xóa sinh viên (các đăng ký học cũng sẽ bị xóa theo nếu có thiết lập cascade)
            $entityManager->remove($student);
            $entityManager->flush();

            $this->addFlash('success', sprintf(
                'Student "%s" has been deleted successfully.',
                $studentName
            ));
        } else {
            $this->addFlash('error', 'Invalid CSRF token. Delete operation failed.');
        }

        return $this->redirectToRoute('student_index');
    }
}