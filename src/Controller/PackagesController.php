<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PackagesController extends AbstractController
{
    #[Route('/pack', name: 'app_pack')]
    public function index(): Response
    {
        $packImages = [];
        $packDir = $this->getParameter('kernel.project_dir') . '/public/assets/images/pack';
        if (is_dir($packDir)) {
            $files = scandir($packDir);
            foreach ($files as $file) {
                if (in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    $packImages[] = 'assets/images/pack/' . $file;
                }
            }
        }
        return $this->render('pack/index.html.twig', [
            'packImages' => $packImages,
        ]);
    }
}