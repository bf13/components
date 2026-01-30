<?php
namespace BF13\Component\Form\Policy;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;

class FormPolicy
{
    protected $policies = [
        'form_process_policy.modal_onsuccess_redirect_onfailure_stay' => 'modal_onsuccess_redirect_onfailure_stay',
        'form_process_policy.inner_onsuccess_redirect_onfailure_stay' => 'inner_onsuccess_redirect_onfailure_stay',
        'form_process_policy.inner_onsuccess_stay_onfailure_stay' => 'inner_onsuccess_stay_onfailure_stay',
        'form_process_policy.page_onsuccess_redirect_onfailure_stay' => 'page_onsuccess_redirect_onfailure_stay',
        'form_process_policy.page_onsuccess_redirect_onfailure_redirect' => 'page_onsuccess_redirect_onfailure_redirect',
        'form_process_policy.page_onsuccess_stay_onfailure_stay' => 'page_onsuccess_stay_onfailure_stay'
    ];

    public function apply($policy, $data)
    {
        if (! isset($this->policies[$policy]))
        {
            throw new \Exception(sprintf('Policy "%s" not found !', $policy));
        }

        $call = $this->policies[$policy];

        return $this->$call($data);
    }

    protected function modal_onsuccess_redirect_onfailure_stay($data)
    {

        if(!isset($data['response_success']))
        {
            $url_redirect = $data['url_redirect'];
            $data['response_success'] = function() use($url_redirect)
            {
                return new JsonResponse(['redirect' => $url_redirect]);
            };
        }

        if(!isset($data['template']))
        {
            $data['template'] = '_Theme/Bootstrap/_partial/modal.form.html.twig';
        }

        return $data;
    }

    protected function inner_onsuccess_redirect_onfailure_stay($data)
    {

        if(!isset($data['template']))
        {
            $data['template'] = 'Common/Main/inner.form.html.twig';
        }

        $data['allow_submit'] = true;

        $url_redirect = $data['url_redirect'];
        $data['response_success'] = function() use($url_redirect)
        {
            return new JsonResponse([
                'url_redirect' => $url_redirect
            ], 200);
        };

        return $data;
    }

    protected function inner_onsuccess_stay_onfailure_stay($data)
    {

        if(!isset($data['template']))
        {
            $data['template'] = 'Common/Main/inner.form.html.twig';
        }

        $data['allow_submit'] = true;

        $data['view_params']['url_destroy'] = $data['url_destroy'];
        $data['view_params']['url_destroy_redirect'] = $data['url_destroy_redirect'];

        return $data;
    }

    protected function page_onsuccess_stay_onfailure_stay($data)
    {

        if(!isset($data['template']))
        {
            $data['template'] = 'Common/Main/form.html.twig';
        }

        $data['view_params']['cancelUrl'] = $data['url_redirect'];

        $url_redirect = $data['url_redirect'];

        // if(!isset($data['response_success']))
        // {
        //     $data['response_success'] = function() use($url_redirect)
        //     {
        //         return new RedirectResponse($url_redirect);
        //     };
        // }

        return $data;
    }

    protected function page_onsuccess_redirect_onfailure_stay($data)
    {

        if(!isset($data['template']))
        {
            $data['template'] = 'Common/Main/form.html.twig';
        }

        $data['view_params']['cancelUrl'] = $data['url_redirect'];

        $url_redirect = $data['url_redirect'];

        if(!isset($data['response_success']))
        {
            $data['response_success'] = function() use($url_redirect)
            {
                return new RedirectResponse($url_redirect);
            };
        }

        return $data;
    }

    protected function page_onsuccess_redirect_onfailure_redirect($data)
    {

        if(!isset($data['template']))
        {
            $data['template'] = 'Common/Main/form.html.twig';
        }

        $data['view_params']['cancelUrl'] = $data['url_redirect'];

        $url_redirect = $data['url_redirect'];

        if(\is_callable($url_redirect))
        {
            $url_redirect = $url_redirect($data);
        }

        if(!isset($data['response_success']))
        {
            $data['response_success'] = function() use($url_redirect)
            {
                return new RedirectResponse($url_redirect);
            };
        };

        if(!isset($data['response_error']))
        {
            $data['response_error'] = function() use($url_redirect)
            {
                return new RedirectResponse($url_redirect);
            };
        };

        return $data;
    }
}