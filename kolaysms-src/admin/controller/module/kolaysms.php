<?php

namespace Opencart\Admin\Controller\Extension\Kolaysms\Module;

class Kolaysms extends \Opencart\System\Engine\Controller
{
    private function autoloadLibrary(): void
    {
        $file = DIR_EXTENSION . 'kolaysms/system/library/kolaysms/autoload.php';
        if (is_file($file)) {
            require_once $file;
        }
    }

    public function index(): void
    {
        $this->load->language('extension/kolaysms/module/kolaysms');
        $this->document->setTitle($this->language->get('heading_title'));
        $this->load->model('extension/kolaysms/module/kolaysms');
        $this->load->model('localisation/order_status');

        $data['breadcrumbs'] = [];
        $data['breadcrumbs'][] = [
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token']),
        ];
        $data['breadcrumbs'][] = [
            'text' => $this->language->get('text_extension'),
            'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module'),
        ];
        $data['breadcrumbs'][] = [
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link('extension/kolaysms/module/kolaysms', 'user_token=' . $this->session->data['user_token']),
        ];

        $token = $this->session->data['user_token'];
        $data['save'] = $this->url->link('extension/kolaysms/module/kolaysms.save', 'user_token=' . $token);
        $data['back'] = $this->url->link('marketplace/extension', 'user_token=' . $token . '&type=module');
        $data['test'] = $this->url->link('extension/kolaysms/module/kolaysms.test', 'user_token=' . $token);
        $data['clear_log'] = $this->url->link('extension/kolaysms/module/kolaysms.clearLog', 'user_token=' . $token);

        $data['module_kolaysms_status'] = $this->config->get('module_kolaysms_status');
        $data['token_saved'] = '' !== (string) $this->config->get('module_kolaysms_token');
        $data['module_kolaysms_ascii_mode'] = $this->storedToggle('module_kolaysms_ascii_mode', true);
        $data['module_kolaysms_admin_phone'] = (string) $this->config->get('module_kolaysms_admin_phone');
        $data['module_kolaysms_admin_new_order'] = $this->storedToggle('module_kolaysms_admin_new_order', true);
        $data['module_kolaysms_admin_template'] = $this->config->get('module_kolaysms_admin_template') ?: $this->defaultAdminTemplate();
        $data['module_kolaysms_log_enabled'] = $this->storedToggle('module_kolaysms_log_enabled', true);

        $templates = $this->model_extension_kolaysms_module_kolaysms->getStatusTemplates();
        $data['order_statuses'] = [];
        foreach ($this->model_localisation_order_status->getOrderStatuses() as $status) {
            $id = (int) $status['order_status_id'];
            $data['order_statuses'][] = [
                'id' => $id,
                'name' => $status['name'],
                'template' => isset($templates[$id]) ? $templates[$id] : $this->defaultStatusTemplate(),
            ];
        }

        $data['logs'] = $this->model_extension_kolaysms_module_kolaysms->getLogs(50);
        $data['test_result'] = isset($this->session->data['kolaysms_test_result']) ? $this->session->data['kolaysms_test_result'] : '';
        $data['test_ok'] = !empty($this->session->data['kolaysms_test_ok']);
        unset($this->session->data['kolaysms_test_result'], $this->session->data['kolaysms_test_ok']);

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/kolaysms/module/kolaysms', $data));
    }

    public function save(): void
    {
        $this->load->language('extension/kolaysms/module/kolaysms');
        $json = [];

        if (!$this->user->hasPermission('modify', 'extension/kolaysms/module/kolaysms')) {
            $json['error'] = $this->language->get('error_permission');
        }

        if (!$json) {
            $this->load->model('setting/setting');
            $post = $this->request->post;
            $token = isset($post['module_kolaysms_token']) ? trim((string) $post['module_kolaysms_token']) : '';
            if ('' === $token) {
                $post['module_kolaysms_token'] = (string) $this->config->get('module_kolaysms_token');
            }
            if (isset($post['module_kolaysms_status_template']) && is_array($post['module_kolaysms_status_template'])) {
                $clean = [];
                foreach ($post['module_kolaysms_status_template'] as $id => $template) {
                    $clean[(int) $id] = (string) $template;
                }
                $post['module_kolaysms_status_templates'] = json_encode($clean);
                unset($post['module_kolaysms_status_template']);
            }
            $this->model_setting_setting->editSetting('module_kolaysms', $post);
            $json['success'] = $this->language->get('text_success');
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    public function test(): void
    {
        $this->load->language('extension/kolaysms/module/kolaysms');
        if (!$this->user->hasPermission('modify', 'extension/kolaysms/module/kolaysms')) {
            $this->session->data['kolaysms_test_ok'] = false;
            $this->session->data['kolaysms_test_result'] = $this->language->get('error_permission');
            $this->response->redirect($this->url->link('extension/kolaysms/module/kolaysms', 'user_token=' . $this->session->data['user_token']));
            return;
        }

        $this->autoloadLibrary();
        $this->load->model('extension/kolaysms/module/kolaysms');
        $phone = isset($this->request->post['test_phone']) ? (string) $this->request->post['test_phone'] : '';
        $store = (string) $this->config->get('config_name');
        $result = $this->model_extension_kolaysms_module_kolaysms->sendSms($phone, 'KolaySMS test message from ' . $store, 'test_sms');
        $ok = $result && $result->isSuccess();
        $this->session->data['kolaysms_test_ok'] = $ok;
        $this->session->data['kolaysms_test_result'] = $ok ? $this->language->get('text_test_sent') : $this->language->get('text_test_failed');
        $this->response->redirect($this->url->link('extension/kolaysms/module/kolaysms', 'user_token=' . $this->session->data['user_token']));
    }

    public function clearLog(): void
    {
        $this->load->language('extension/kolaysms/module/kolaysms');
        if ($this->user->hasPermission('modify', 'extension/kolaysms/module/kolaysms')) {
            $this->load->model('extension/kolaysms/module/kolaysms');
            $this->model_extension_kolaysms_module_kolaysms->clearLogs();
        }
        $this->response->redirect($this->url->link('extension/kolaysms/module/kolaysms', 'user_token=' . $this->session->data['user_token']));
    }

    public function install(): void
    {
        $this->load->model('setting/event');
        $this->model_setting_event->deleteEventByCode('kolaysms_order_history');
        $this->model_setting_event->addEvent([
            'description' => 'KolaySMS: SMS on order status change',
            'code' => 'kolaysms_order_history',
            'trigger' => 'catalog/model/checkout/order.addHistory/after',
            'action' => 'extension/kolaysms/events.eventAddHistory',
            'status' => 1,
            'sort_order' => 1,
        ]);

        $this->load->model('user/user_group');
        $this->model_user_user_group->addPermission($this->user->getGroupId(), 'access', 'extension/kolaysms/module/kolaysms');
        $this->model_user_user_group->addPermission($this->user->getGroupId(), 'modify', 'extension/kolaysms/module/kolaysms');

        $this->load->model('setting/setting');
        $this->model_setting_setting->editSetting('module_kolaysms', [
            'module_kolaysms_status' => '0',
            'module_kolaysms_token' => '',
            'module_kolaysms_ascii_mode' => '1',
            'module_kolaysms_admin_phone' => '',
            'module_kolaysms_admin_new_order' => '1',
            'module_kolaysms_admin_template' => $this->defaultAdminTemplate(),
            'module_kolaysms_log_enabled' => '1',
            'module_kolaysms_status_templates' => '{}',
        ]);

        $this->load->model('extension/kolaysms/module/kolaysms');
        $this->model_extension_kolaysms_module_kolaysms->install();
    }

    public function uninstall(): void
    {
        $this->load->model('setting/event');
        $this->model_setting_event->deleteEventByCode('kolaysms_order_history');
        $this->load->model('extension/kolaysms/module/kolaysms');
        $this->model_extension_kolaysms_module_kolaysms->uninstall();
    }

    private function storedToggle(string $key, bool $default): bool
    {
        $value = $this->config->get($key);
        if (null === $value || false === $value) {
            return $default;
        }

        return '0' !== (string) $value && '' !== (string) $value;
    }

    private function defaultAdminTemplate(): string
    {
        return 'New order #{order_id} from {firstname} {lastname}. Total: {total} {currency}.';
    }

    private function defaultStatusTemplate(): string
    {
        return 'Hello {firstname}, your order #{order_id} is now {status}. Total: {total} {currency}. {store_name}';
    }
}
