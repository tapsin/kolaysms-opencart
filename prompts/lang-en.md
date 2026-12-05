Write an OpenCart 4 admin language file (PHP) for the KolaySMS module, English (en-gb).
Output ONLY the PHP file.

Rules:
- Start with <?php
- Use the $_['key'] = 'value'; format, one per line
- Single-quoted PHP strings; escape inner single quotes
- No functions, no closing ?>
- English UI strings, concise and professional

Include exactly these keys (and you may add button_save, button_back, text_home, text_enabled, text_disabled only if useful; OC usually provides those globally, so you may omit them):

heading_title = KolaySMS
text_extension = Extensions
text_success = Success: You have modified KolaySMS!
text_edit = KolaySMS settings
text_log = Sent-message log
text_token_saved = Saved (leave blank to keep)
text_placeholders = Placeholders: {order_id}, {firstname}, {lastname}, {telephone}, {email}, {status}, {total}, {currency}, {store_name}, {comment}, {date}
text_test_sent = Test SMS sent successfully.
text_test_failed = Test SMS failed. Check the token, the phone number and the log.
text_no_logs = No log entries found.
text_confirm_clear = Clear the entire log?
text_otp_v2 = Phone OTP at customer registration is planned for a future version.
help_token = Get your API token from <a href="https://kolaysms.com.tr" target="_blank" rel="noopener">kolaysms.com.tr</a>. A KolaySMS account is required. Leave the field blank to keep the saved token.
help_ascii_mode = KolaySMS accepts UTF-8, but some mobile operators may not deliver messages that contain Turkish characters. Leave this enabled unless you have confirmed delivery of accented text. Uncheck it to send UTF-8 unchanged. ASCII mode is the recommended default.
entry_status = Status
entry_token = API token
entry_ascii_mode = Transliterate Turkish characters to ASCII (recommended default)
entry_admin_phone = Admin phone (new-order SMS)
entry_admin_new_order = Send a new-order SMS to the admin phone
entry_admin_template = Admin new-order template
entry_status_templates = Customer SMS templates by order status (leave a status blank to skip it)
entry_log_enabled = Keep a sent-message log
entry_test_phone = Test phone number
button_test = Send test SMS
button_clear_log = Clear log
column_date = Date
column_phone = Phone
column_status = Status
column_context = Context
column_message = Message
column_message_id = Message ID
column_error = Error
error_permission = Warning: You do not have permission to modify KolaySMS!
error_phone = Invalid Turkish mobile number.
error_token = API token is missing.
error_message = Message is empty.

Use the help_ascii_mode and help_token texts verbatim as given.
