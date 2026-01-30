<?php
namespace BF13\Component\Controller;

use BF13\Component\Form\Model\ValidateAction;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;


trait crudControllerTrait {

    protected $POSTACTION_ONSUCCESS_REDIRECT = 'onsuccess_redirect';
    protected $POSTACTION_ONSUCCESS_STAY = 'onsuccess_stay';
    protected $POSTACTION_ONFAILURE_STAY = 'onfailure_stay';


    protected function listRender($data)
    {
        $data = array_merge([
            'template' => 'Common/Main/list.html.twig',
            'view_params' => [],
            'modal_action' => false,
            'actions' => null,
            'actions_options' => [
            ],
            'datagrid_options' => [
                'query' => ['*'],
                'object' => null,
                'pager' => null,
                'options' => ['default' => 'name']
            ],
            ], $data);

        $data['datagrid_options'] = array_merge([
                'query' => ['*'],
                'object' => null,
                'pager' => null,
                'options' => ['default' => 'name']
            ], $data['datagrid_options']);

        if(! isset($data['response']))
        {
            $data['response'] = function($data) {

                return $this->render($data['template'], $data['view_params']);
            };
        }

        $options = $data['datagrid_options']['options'];

        $actions = $this->generateLinkActions($data['actions'], $data['actions_options']);
        $options['row_actions'] = $actions['datagrid_actions'];
//        $options['global_actions'] = $actions['global_actions'];

        $datagrid = $this->generateDatagrid($data['datagrid'], $data['datagrid_options']['query'], $data['datagrid_options']['pager'], $options);

        $data['view_params']['datagrid'] = $datagrid;
        $data['view_params']['global_actions'] = $actions['global_actions'];

        return $data['response']($data);
    }

    protected function formProcess($data)
    {
        /**
         * @var Request $request
         */
        $request = $data['request'];
        $response = null;
        $repo = $this->getDomainRepository();

        if (! isset($data['object']))
        {
            if ($data['object_type'] == 'Entity') {

                $data['object'] = $repo->getHandler($data['object_class'])->create($data['factory_data']);

            } else if ($data['object_type'] == 'Object') {

                $data['object'] = new $data['object_class'];
            }
        }

        $form = $this->generateForm($data['form'], $data['object'], $data['form_options']);

        if ('POST' == $request->getMethod() || (isset($data['form_options']['method']) && $data['form_options']['method'] == "GET")) {

            try {

                $this->validateForm($form, $request);

                $data['form_post_action']($form, $request, $repo, $data);

                if(isset($data['response_success']))
                {
                    return $data['response_success']($form, $request, $data);

                } else if(isset($data['response']))
                {
                    return $data['response']($form, $request, $data);
                }

            } catch (\Exception $e) {

                $this->addErrorMessage("Erreur: Le formulaire n'est pas valide !");

                $this->logger->error('form errors: ' . $e);

                if(isset($data['response_error']))
                {
                    return $data['response_error']($form, $request, $data);
                }

                $response = new Response('', 422);
            }
        }

        $params = array_merge([
            'form' => $form->createView(),
        ],$data['view_params']);

        return $this->render($data['template'], $params, $response);
    }

    protected function createRender($data)
    {
        $data = array_merge([
            'form_process_policy' => 'page_onsuccess_redirect_onfailure_stay',
            'form_options' => [],
            'view_params' => [],
            'factory_data' => [],
            'form_post_action' => function ($form, $request, $repo) {
                $item = $form->getData();
                $repo->store($item);
                $this->addSuccessMessage('Formulaire sauvegardé');
            },
            ], $data);

        $data = $this->FormPolicy->apply($data['form_process_policy'], $data);

        return $this->formProcess($data);
    }

    protected function editRender($data)
    {
        $data = array_merge([
            'form_process_policy' => 'page_onsuccess_redirect_onfailure_stay',
            'form_options' => [],
            'view_params' => [],
            'render_action' => 'page',
            'url_destroy' => '#',
            'url_destroy_redirect' => '#',
            'form_post_action' => function ($form, $request, $repo) {
                $item = $form->getData();
                $repo->store($item);
                $this->addSuccessMessage('Formulaire sauvegardé');
            }
        ], $data);

        if (! isset($data['object'])) {
            $repo = $this->getDomainRepository();

            if (! $data['object'] = $repo->getHandler($data['object_class'])->retrieve([
                'id' => $data['object_id']
            ])) {
                throw new NotFoundHttpException();
            }
        }

        $data = $this->FormPolicy->apply($data['form_process_policy'], $data);

        return $this->formProcess($data);
    }

    protected function deleteRender($data = [])
    {
        $data = array_merge([
            'template' => '_Theme/Bootstrap/_partial/modal.delete.html.twig',
            'form_process_policy' => 'form_process_policy.modal_onsuccess_redirect_onfailure_stay',
            'url_redirect' => null,
            'form' => 'BF13\Component\Form:resources/ValidateAction.form.yaml',
            'form_options' => [],
            'view_params' => [],
            'label' => function ($item) {
            return $item->getName();
            }
            ], $data);


        $repo = $this->getDomainRepository();

        if (! isset($data['object']) && ! $data['object'] = $repo->getHandler($data['object_class'])->retrieve(['id' => $data['object_id']])) {
            throw new NotFoundHttpException();
        }

        $data['object_to_remove'] = $data['object'];

        if (! isset($data['form_post_action']))
        {
            $data['form_post_action'] = function ($form, $request, $repo) use($data){
                $repo->delete($data['object_to_remove']);
                $this->addSuccessMessage("L'élément a été supprimé !");
            };
        }

        $data['view_params']['label'] = $data['label']($data['object_to_remove']);

        $data['object'] = new ValidateAction();

        $data = $this->FormPolicy->apply($data['form_process_policy'], $data);

        return $this->formProcess($data);
    }

    protected function validateRender($data = [])
    {
        $data = array_merge([
            'template' => '_Theme/Bootstrap/_partial/modal.delete.html.twig',
            'form_process_policy' => 'form_process_policy.modal_onsuccess_redirect_onfailure_stay',
            'url_redirect' => null,
            'form' => 'BF13\Component:Form/resources/ValidateAction.form.yaml',
            'form_options' => [],
            'view_params' => [
                'message' => 'You must check the box to validate the action',
            ],
            'label' => function ($item) {
            return $item->getName();
            }
            ], $data);


        $repo = $this->getDomainRepository();

        if (! isset($data['object']) && ! $data['object'] = $repo->getHandler($data['object_class'])->retrieve(['id' => $data['object_id']])) {
            throw new NotFoundHttpException();
        }

        $data['object_to_remove'] = $data['object'];

        if (! isset($data['form_post_action']))
        {
            $data['form_post_action'] = function ($form, $request, $repo) use($data){
                $this->addSuccessMessage("L'action a été confirmée !");
            };
        }

        $data['view_params']['label'] = $data['label']($data['object_to_remove']);

        $data['object'] = new ValidateAction();

        $data = $this->FormPolicy->apply($data['form_process_policy'], $data);

        return $this->formProcess($data);
    }
}