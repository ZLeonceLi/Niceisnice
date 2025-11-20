<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\MemberRepository;
use App\Entity\Member;

#[Route('/member')]
class MemberController extends AbstractController
{
    /**
     * Check if the current user can access the given member's data.
     * Only the member themselves or an admin can access.
     */
    private function canAccessMember(Member $member): bool
    {
        $user = $this->getUser();

        // Anonymous users cannot access member data
        if (!$user instanceof Member) {
            return false;
        }

        // Admins can access everything
        if (in_array('ROLE_ADMIN', $user->getRoles())) {
            return true;
        }

        // User can access their own data
        return $user === $member;
    }

    #[Route(name: 'app_member_index', methods: ['GET'])]
    public function index(MemberRepository $memberRepository): Response
    {
        // Only admins can see the list of all members
        if (!$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException(
                'Only administrators can view the member list.'
            );
        }

        return $this->render('member/index.html.twig', [
            'members' => $memberRepository->findAll(),
        ]);
    }

    #[Route('/{id}', name: 'app_member_show', methods: ['GET'])]
    public function show(Member $member): Response
    {
        // Check if user can access this member's data
        $hasAccess = $this->isGranted('ROLE_ADMIN') ||
                     ($this->getUser() === $member);

        if (!$hasAccess) {
            throw $this->createAccessDeniedException(
                "You cannot access another member's profile!"
            );
        }

        return $this->render('member/show.html.twig', [
            'member' => $member,
        ]);
    }

}
