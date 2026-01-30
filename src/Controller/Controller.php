<?php
namespace BF13\Component\Controller;

use Symfony\Component\Form\Exception\InvalidArgumentException;
use Symfony\Component\Form\Form;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController as baseController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Psr\Log\LoggerInterface;

use BF13\Component\Storage\DoctrineUnit\Connector;
use BF13\Component\Form\FormGenerator;
use BF13\Component\Datagrid\DatagridGenerator;
use BF13\Component\Form\Model\ValidateAction;
use BF13\Component\Form\Policy\FormPolicy;
use BF13\Component\LinkAction\LinkAction;
use BF13\Component\Tab\TabLoader;

/**
 *
 * @author FYAMANI
 *
 */
class Controller extends baseController
{
    protected $dom_repository;

    protected $form_generator;

    protected $datagrid_generator;

    protected $logger;

    protected $session;

    protected $link_action_generator;

    protected $FormPolicy;

    protected $TabLoader;

    public function __construct(
        Connector $dom_repository,
        FormGenerator $form_generator,
        DatagridGenerator $datagrid_generator,
        LoggerInterface $logger,
        RequestStack $RequestStack,
        LinkAction $link_action_generator,
        FormPolicy $FormPolicy,
        TabLoader $TabLoader
        )
    {
        $this->dom_repository = $dom_repository;

        $this->form_generator = $form_generator;

        $this->datagrid_generator = $datagrid_generator;

        $this->logger = $logger;

        $this->session = $RequestStack->getSession();

        $this->link_action_generator = $link_action_generator;

        $this->FormPolicy = $FormPolicy;

        $this->TabLoader = $TabLoader;
    }

    /**
     * retourne le service de gestion du méta modèle
     * @deprecated version
     */
    protected function getDomainRepository()
    {
        return $this->dom_repository;
    }

    protected function validateForm(Form $form, $request_data)
    {
        $form->handleRequest($request_data);

        if(! $form->isSubmitted())
        {
            return;
        }

        if (! $form->isValid()) {

            $msg = $form->getErrors();

            $errors = [];

            foreach($msg as $error)
            {
                $errors[] = sprintf('["%s": %s]', $error->getCause()->getPropertyPath(), $error->getMessage());
            }

            $msg = implode(' - ', $errors);

            throw new InvalidArgumentException($msg);
        }

        return true;
    }

    protected function validateDataForm(Form $form, $data)
    {
        $form->submit($data);

        if (! $form->isValid()) {

            $msg = $form->getErrors();

            if (sizeOf($msg)) {

                $msg = array_map(function ($message) {

                    return $message->getMessage();
                }, $msg);

                $msg = "\n- " . implode("\n- ", $msg);
            } else {

                $msg = "\n-> " . $form->getErrors(true, false);
            }

            $this->logger->error('Erreur formulaire: ' . $msg);

            throw new InvalidArgumentException($msg);
        }
    }

    // protected function isGranted($attribute, $subject = null): bool
    // {
    //     return parent::isGranted($attributes, $object);
    // }

    protected function generateTabs($model, $data = null, $options = array())
    {
        $tabs = $this->TabLoader->build($model, $data, $options);

        return $tabs;
    }


    protected function generateForm($model, $data = null, $options = array())
    {
        $form = $this->form_generator->buildForm($model, $data, $options);

        return $form;
    }

    protected function generateLinkActions($model, $config = array())
    {
        $datagrid = $this->link_action_generator->build($model, $config);

        return $datagrid;
    }

    protected function generateDatagrid($model, $data = null, $pager = null, $config = array())
    {
        $datagrid = $this->datagrid_generator->buildDatagrid($model, $data, $pager, $config);

        return $datagrid;
    }

    protected function addSuccessMessage($msg)
    {
        $this->session
            ->getFlashBag()
            ->add('success', $msg);
    }

    protected function addWarningMessage($msg)
    {
        $this->session
            ->getFlashBag()
            ->add('warning', $msg);
    }

    protected function addErrorMessage($msg)
    {
        $this->session
            ->getFlashBag()
            ->add('danger', $msg);
    }

    protected function getValidateActionForm()
    {
        $ValidateAction = new ValidateAction();

        $form = $this->generateForm('BF13BusinessApplicationBundle:form:ValidateAction', $ValidateAction);

        return $form;
    }

    protected function renderCreateAction($data = [])
    {
        $data = array_merge([
            'form_options' => [],
            'form_post_action' => function ($form, $request, $repo) {
                $item = $form->getData();
                $repo->store($item);
                $this->addSuccessMessage('Formulaire sauvegardé');
            }
        ], $data);

        /** @var Request $request */
        $request = $data['request'];
        $repo = $this->getDomainRepository();

        if (! isset($data['object'])) {
            $data['object'] = $repo->getHandler($data['object_class'])->create($data['factory_data']);
        }

        $form = $this->generateForm($data['form'], $data['object'], $data['form_options']);

        if ('POST' == $request->getMethod()) {
            try {

                $this->validateForm($form, $request);

                $data['form_post_action']($form, $request, $repo);

                return new JsonResponse([], 204);
            } catch (\Exception $e) {

                $this->addErrorMessage("Erreur: Le formulaire n'est pas valide !");

                $this->logger->addError($e->getMessage());
            }
        }

        return $this->render($data['template'], array(
            'form' => $form->createView()
        ));
    }

    protected function renderDeleteAction($data = [])
    {
        $data = array_merge([
            'form_post_action' => function ($data, $request, $repo) {
                $repo->delete($data['object']);
            },
            'label' => function ($item) {
                return $item->getName();
            }
        ], $data);

        $request = $data['request'];
        $repo = $this->getDomainRepository();

        if (! isset($data['object'])) {
            if (! $data['object'] = $repo->getHandler($data['object_class'])->retrieve([
                'id' => $data['object_id']
            ])) {
                throw new NotFoundHttpException();
            }
        }

        $getLabel = $data['label']($data['object']);

        $form = $this->generateForm('BF13BusinessApplicationBundle:form:ValidateAction', new ValidateAction());

        if ('POST' == $request->getMethod()) {
            try {

                $this->validateForm($form, $request);

                $data['form_post_action']($data, $request, $repo);

                $this->addSuccessMessage(sprintf('L\'élement "%s" a été supprimé.', $getLabel));

                return new JsonResponse([], 204);
            } catch (\Exception $e) {

                $this->addErrorMessage("Erreur: Le formulaire n'est pas valide !");

                $this->logger->addError($e->getMessage());
            }
        }

        return $this->render($data['template'], array(
            'form' => $form->createView(),
            'label' => $getLabel
        ));
    }

    protected function renderEditAction($data = [])
    {
        $data = array_merge([
            'form_options' => [],
            'modal_action' => false,
            'url_destroy' => '#',
            'url_destroy_redirect' => '#',
            'form_post_action' => function ($form, $request, $repo) {
                $item = $form->getData();
                $repo->store($item);
                $this->addSuccessMessage('Formulaire sauvegardé');
            }
        ], $data);

        $request = $data['request'];
        $repo = $this->getDomainRepository();

        if (! isset($data['object'])) {
            if (! $data['object'] = $repo->getHandler($data['object_class'])->retrieve([
                'id' => $data['object_id']
            ])) {
                throw new NotFoundHttpException();
            }
        }

        $form = $this->generateForm($data['form'], $data['object'], $data['form_options']);

        if ('POST' == $request->getMethod()) {
            try {

                $this->validateForm($form, $request);

                $data['form_post_action']($form, $request, $repo);

                if ($data['modal_action']) {
                    return new JsonResponse([], 204);
                }
            } catch (\Exception $e) {

                $this->addErrorMessage("Erreur: Le formulaire n'est pas valide !");

                $this->logger->addError($e->getMessage());
            }
        }

        return $this->render($data['template'], array(
            'form' => $form->createView(),
            'allow_submit' => ! ($data['modal_action']),
            'url_destroy' => $data['url_destroy'],
            'url_destroy_redirect' => $data['url_destroy_redirect']
        ));
    }
}
