<?php

namespace Opencart\Catalog\Controller\Extension\Kolaysms;

class Events extends \Opencart\System\Engine\Controller
{
    /**
     * Trigger: catalog/model/checkout/order.addHistory/after
     *
     * @param array<int, mixed> $args
     */
    public function eventAddHistory(string &$route, array &$args, &$output): void
    {
        unset($route, $output);
        $order_id = isset($args[0]) ? (int) $args[0] : 0;
        $status_id = isset($args[1]) ? (int) $args[1] : 0;
        $comment = isset($args[2]) ? (string) $args[2] : '';

        try {
            $this->load->model('extension/kolaysms/module/kolaysms');
            $this->model_extension_kolaysms_module_kolaysms->handleHistory($order_id, $status_id, $comment);
        } catch (\Throwable $exception) {
            $this->log->write('KolaySMS event error: ' . $exception->getMessage());
        }
    }
}
