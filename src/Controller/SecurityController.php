<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route('/login', name: 'login')]
    public function login(AuthenticationUtils $authenticationUtils)
    {
        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route('/logout', name: 'logout')]
    public function logout()
    {
        throw new \Exception('Logout handled by Symfony.');
    }

    #[Route('/home', name: 'home')]
    public function home()
    {
        if ($this->isGranted('ROLE_ADMIN')) {
            return $this->redirectToRoute('admin');
        }

        if ($this->isGranted('ROLE_SERVEUR')) {
            return $this->redirectToRoute('serveur');
        }

        if ($this->isGranted('ROLE_CUISINE')) {
            return $this->redirectToRoute('cuisine');
        }

        if ($this->isGranted('ROLE_PROPRIETAIRE')) {
            return $this->redirectToRoute('proprietaire');
        }

        throw $this->createAccessDeniedException();
    }
}
