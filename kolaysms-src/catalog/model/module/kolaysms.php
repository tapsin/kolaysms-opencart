<?php

namespace Opencart\Catalog\Model\Extension\Kolaysms\Module;

class Kolaysms extends \Opencart\System\Engine\Model
{
    public function handleHistory(int $order_id, int $status_id, string $comment = ''): void
    {
        if (!$this->isEnabled() || $order_id < 1 || $status_id < 1) {
            return;
        }

        $this->load->model('checkout/order');
        $order = $this->model_checkout_order->getOrder($order_id);
        if (!$order) {
            return;
        }

        $vars = $this->vars($order, $comment);

        $templates = $this->statusTemplates();
        $template = isset($templates[$status_id]) ? trim((string) $templates[$status_id]) : '';
        if ('' !== $template) {
            $phone = isset($order['telephone']) ? (string) $order['telephone'] : '';
            $this->sendSms($phone, \KolaySms\Module\Templates::render($template, $vars), 'order_status');
        }

        if ($this->isToggle('module_kolaysms_admin_new_order', true) && $this->isFirstHistory($order_id)) {
            $adminPhone = (string) $this->config->get('module_kolaysms_admin_phone');
            $adminTemplate = trim((string) $this->config->get('module_kolaysms_admin_template'));
            if ('' === $adminTemplate) {
                $adminTemplate = 'New order #{order_id} from {firstname} {lastname}. Total: {total} {currency}.';
            }
            if ('' !== $adminPhone) {
                $this->sendSms($adminPhone, \KolaySms\Module\Templates::render($adminTemplate, $vars), 'admin_new_order');
            }
        }
    }

    /**
     * @return \KolaySms\MessageResult|null
     */
    public function sendSms(string $phone, string $message, string $context)
    {
        $this->autoloadLibrary();
        $token = (string) $this->config->get('module_kolaysms_token');
        $asciiMode = $this->isToggle('module_kolaysms_ascii_mode', true);

        $transport = null;
        if (isset($GLOBALS['kolaysms_test_transport']) && $GLOBALS['kolaysms_test_transport'] instanceof \KolaySms\Http\TransportInterface) {
            $transport = $GLOBALS['kolaysms_test_transport'];
        }

        try {
            $client = new \KolaySms\Client($token, ['ascii_mode' => $asciiMode], $transport);
            $result = $client->send($phone, $message);
        } catch (\KolaySms\Exception\KolaySmsException $exception) {
            $result = \KolaySms\MessageResult::failure('exception', 0, $exception->getMessage());
        }

        if ($this->isToggle('module_kolaysms_log_enabled', true)) {
            $hidden = \KolaySms\Module\Templates::hideOtp($context, $message);
            $this->addLog(
                \KolaySms\Phone::normalize($phone) ?: $phone,
                $result->isSuccess() ? 'sent' : 'failed',
                $context,
                $hidden,
                $result->getMessageId(),
                $result->isSuccess() ? '' : ($result->getBody() ?: $result->getErrorCode())
            );
        }

        return $result;
    }

    /**
     * @param array<string, mixed> $order
     *
     * @return array<string, string>
     */
    private function vars(array $order, string $comment): array
    {
        return [
            'order_id' => (string) $order['order_id'],
            'firstname' => (string) $order['firstname'],
            'lastname' => (string) $order['lastname'],
            'telephone' => (string) $order['telephone'],
            'email' => (string) $order['email'],
            'status' => (string) $order['order_status'],
            'total' => $this->currency->format($order['total'], $order['currency_code'], $order['currency_value']),
            'currency' => (string) $order['currency_code'],
            'store_name' => (string) $order['store_name'],
            'comment' => $comment,
            'date' => (string) $order['date_added'],
        ];
    }

    /**
     * @return array<int, string>
     */
    private function statusTemplates(): array
    {
        $raw = $this->config->get('module_kolaysms_status_templates');
        if (is_array($raw)) {
            $out = [];
            foreach ($raw as $id => $template) {
                $out[(int) $id] = (string) $template;
            }

            return $out;
        }
        $decoded = json_decode((string) $raw, true);
        if (!is_array($decoded)) {
            return [];
        }
        $out = [];
        foreach ($decoded as $id => $template) {
            $out[(int) $id] = (string) $template;
        }

        return $out;
    }

    private function isFirstHistory(int $order_id): bool
    {
        $query = $this->db->query("SELECT COUNT(*) AS `total` FROM `" . DB_PREFIX . "order_history` WHERE `order_id` = '" . $order_id . "'");

        return isset($query->row['total']) && (int) $query->row['total'] <= 1;
    }

    public function addLog(string $phone, string $status, string $context, string $message, string $messageId, string $error): void
    {
        $exists = $this->db->query("SHOW TABLES LIKE '" . DB_PREFIX . "kolaysms_log'");
        if (!$exists->num_rows) {
            return;
        }
        $this->db->query(
            "INSERT INTO `" . DB_PREFIX . "kolaysms_log` SET
            `phone` = '" . $this->db->escape($phone) . "',
            `status` = '" . $this->db->escape($status) . "',
            `context` = '" . $this->db->escape($context) . "',
            `message` = '" . $this->db->escape($message) . "',
            `message_id` = '" . $this->db->escape($messageId) . "',
            `error` = '" . $this->db->escape($error) . "',
            `date_added` = NOW()"
        );
    }

    private function isEnabled(): bool
    {
        return $this->isToggle('module_kolaysms_status', false);
    }

    private function isToggle(string $key, bool $default): bool
    {
        $value = $this->config->get($key);
        if (null === $value || false === $value) {
            return $default;
        }

        return '0' !== (string) $value && '' !== (string) $value;
    }

    private function autoloadLibrary(): void
    {
        $file = DIR_EXTENSION . 'kolaysms/system/library/kolaysms/autoload.php';
        if (is_file($file)) {
            require_once $file;
        }
    }
}
