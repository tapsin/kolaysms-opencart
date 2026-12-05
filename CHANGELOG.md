# Changelog

## 1.0.0 - 2026-12-05

- Initial OpenCart 4.x extension.
- Admin settings: API token, ASCII mode (on by default), test SMS, per-status templates, admin new-order SMS, sent-message log.
- Event: `catalog/model/checkout/order.addHistory/after`.
- Success is parsed from a KolaySMS body containing `ID:<message id>`.
- Phone numbers are normalised to `905XXXXXXXXX`.
- Registration OTP is not included (planned for v2).
