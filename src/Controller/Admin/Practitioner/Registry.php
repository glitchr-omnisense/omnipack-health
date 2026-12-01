<?php

namespace Base\Health\Controller\Admin\Practitioner;

use Base\Admin\Attribute\CrudAction;
use Base\Admin\Controller\AbstractCrudAction;
use Base\Health\Controller\Admin\Crud\PractitionerCrudController;
use Base\Health\Entity\Practitioner;
use Base\Health\Service\PractitionerRegistry;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\Translation\TranslatorInterface;

/** "Lire l'Annuaire Santé". */
#[CrudAction('/{entityId}/registry', crud: PractitionerCrudController::class)]
final class Registry extends AbstractCrudAction
{
    public function __construct(private readonly ?PractitionerRegistry $registry = null, private readonly ?TranslatorInterface $translator = null)
    {
    }

    public function __invoke(Request $request, string $entityId): Response
    {
        /** @var Practitioner $practitioner */
        $practitioner = $this->findEntity($entityId);
        try {
            $professional = $this->registry?->refresh($practitioner);
            if (null === $professional) {
                $this->addFlash('warning', $this->translator?->trans(null === $practitioner->getRpps() ? 'admin.registry.no_rpps' : 'admin.registry.unknown', [], 'health') ?? '');
            } else {
                $this->addFlash('success', $this->translator?->trans('admin.registry.read', ['name' => $professional->name(), 'profession' => (string) ($professional->profession ?? '—')], 'health') ?? '');
            }
        } catch (\Throwable $e) {
            $this->addFlash('danger', $this->translator?->trans('admin.registry.unavailable', ['error' => $e->getMessage()], 'health') ?? $e->getMessage());
        }

        return $this->redirect((string) ($request->headers->get('referer') ?: $this->generateUrl('admin_crud_practitioners_index')));
    }
}
