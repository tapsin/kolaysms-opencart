<?php

namespace Opencart\Admin\Model\Extension\Kolaysms\Module;

class Kolaysms extends \Opencart\System\Engine\Model
{
    public function install(): void
    {
        $this->db->query("CREATE TABLE IF NOT EXISTS `" . DB_PREFIX . "kolaysms_log` (
            `log_id` INT(11) NOT NULL AUTO_INCREMENT,
            `phone` VARCHAR(32) NOT NULL DEFAULT '',
            `status` VARCHAR(16) NOT NULL DEFAULT '',
            `context` VARCHAR(64) NOT NULL DEFAULT '',
            `message` TEXT,
            `message_id` VARCHAR(64) NOT NULL DEFAULT '',
            `error` TEXT,
            `date_added` DATETIME NOT NULL,
            PRIMARY KEY (`log_id`),
            KEY `date_added` (`date_added`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    public function uninstall(): void
    {
        $this->db->query("DROP TABLE IF EXISTS `" . DB_PREFIX . "kolaysms_log`");
    }

    /**
     * @return array<int, string>
     */
    public function getStatusTemplates(): array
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

    /**
     * @return list<array<string, string>>
     */
    public function getLogs(int $limit = 50): array
    {
        $limit = max(1, min(200, $limit));
        $query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "kolaysms_log` ORDER BY `log_id` DESC LIMIT " . $limit);
        $rows = [];
        if (!empty($query->rows)) {
            foreach ($query->rows as $row) {
                $rows[] = [
                    'date_added' => $row['date_added'],
                    'phone' => $row['phone'],
                    'status' => $row['status'],
                    'context' => $row['context'],
                    'message' => $row['message'],
                    'message_id' => $row['message_id'],
                    'error' => $row['error'],
                ];
            }
        }

        return $rows;
    }

    public function clearLogs(): void
    {
        $this->db->query("TRUNCATE TABLE `" . DB_PREFIX . "kolaysms_log`");
    }

    /**
     * @return \KolaySms\MessageResult|null
     */
    public function sendSms(string $phone, string $message, string $context)
    {
        $file = DIR_EXTENSION . 'kolaysms/system/library/kolaysms/autoload.php';
        if (is_file($file)) {
            require_once $file;
        }

        $token = (string) $this->config->get('module_kolaysms_token');
        $ascii = $this->config->get('module_kolaysms_ascii_mode');
        $asciiMode = (null === $ascii || false === $ascii) ? true : ('0' !== (string) $ascii && '' !== (string) $ascii);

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

        if ($this->logEnabled()) {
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

    public function addLog(string $phone, string $status, string $context, string $message, string $messageId, string $error): void
    {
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

    private function logEnabled(): bool
    {
        $value = $this->config->get('module_kolaysms_log_enabled');
        if (null === $value || false === $value) {
            return true;
        }

        return '0' !== (string) $value && '' !== (string) $value;
    }
}
