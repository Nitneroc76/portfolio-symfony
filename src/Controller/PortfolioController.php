<?php
namespace App\Controller;

use App\Form\ContactType;
use App\Service\ProjectService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class PortfolioController extends AbstractController
{
    public function __construct(
        private ProjectService $projectService
    ) {}

    #[Route('/', name: 'app_home')]
    public function home(Request $request, MailerInterface $mailer): Response
    {
        $contactForm = $this->createForm(ContactType::class);
        $contactForm->handleRequest($request);

        if ($contactForm->isSubmitted() && $contactForm->isValid()) {
            $data = $contactForm->getData();
            
            // Créer et envoyer l'email
            $email = (new Email())
                ->from($data['email'])
                ->to('requier.corentin@gmail.com')
                ->replyTo($data['email'])
                ->subject('Nouveau message depuis le portfolio - ' . $data['name'])
                ->html(sprintf(
                    '<h2>📨 Nouveau message de contact</h2>
                    <hr>
                    <p><strong>👤 Nom :</strong> %s</p>
                    <p><strong>📧 Email :</strong> %s</p>
                    <hr>
                    <h3>💬 Message :</h3>
                    <p>%s</p>',
                    htmlspecialchars($data['name']),
                    htmlspecialchars($data['email']),
                    nl2br(htmlspecialchars($data['message']))
                ));

            try {
                $mailer->send($email);
                $this->addFlash('success', 'Merci pour votre message ! Je vous répondrai bientôt.');
            } catch (\Exception $e) {
                $this->addFlash('error', 'Une erreur est survenue lors de l\'envoi du message. Veuillez réessayer.');
            }
            
            return $this->redirectToRoute('app_home', ['_fragment' => 'contact']);
        }

        return $this->render('home/index.html.twig', [
            'contactForm' => $contactForm->createView(),
            'projects' => $this->projectService->getAllProjects(),
        ]);
    }

    #[Route('/projet/{id}', name: 'app_project_detail')]
    public function projectDetail(string $id): Response
    {
        $project = $this->projectService->getProjectById($id);
        
        if (!$project) {
            throw $this->createNotFoundException('Projet non trouvé');
        }

        return $this->render('portfolio/project_detail.html.twig', [
            'project' => $project,
        ]);
    }
}