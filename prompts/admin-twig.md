Write an OpenCart 4.x admin Twig template for the KolaySMS module.

File purpose: admin settings + test SMS + per-status templates + a log table.
Output ONLY the Twig file, nothing else.

Follow the official OpenCart 4 admin form pattern:
- Start with `{{ header }}{{ column_left }}`
- End with `{{ footer }}`
- Page header with float-end buttons, h1 heading_title, breadcrumb loop
- Save button: type="submit" form="form-module" class="btn btn-primary", icon fa-solid fa-save, title="{{ button_save }}"
- Back button: href="{{ back }}" class="btn btn-light", icon fa-solid fa-reply
- Card with card-header `{{ text_edit }}` and card-body
- Form id="form-module" action="{{ save }}" method="post" data-oc-toggle="ajax"

Form fields (Bootstrap 5 row mb-3, col-sm-2 label, col-sm-10 input). Use these exact names and variables:

1. Status switch:
   hidden input module_kolaysms_status value 0
   checkbox module_kolaysms_status value 1, checked if module_kolaysms_status is truthy
   label entry_status

2. API token (password, autocomplete="off"):
   name="module_kolaysms_token" id="input-token" class="form-control"
   value must stay empty (never print a token). Placeholder: {{ text_token_saved }} if token_saved else empty
   help text: {{ help_token }} (may contain HTML, so use {{ help_token|raw }} )

3. ASCII mode checkbox (recommended default on):
   hidden module_kolaysms_ascii_mode value 0
   checkbox module_kolaysms_ascii_mode value 1, checked if module_kolaysms_ascii_mode
   label entry_ascii_mode
   help: {{ help_ascii_mode }}

4. Admin notification phone: module_kolaysms_admin_phone, placeholder e.g. 0532 123 45 67, label entry_admin_phone

5. Send admin SMS on new order:
   hidden module_kolaysms_admin_new_order value 0
   checkbox module_kolaysms_admin_new_order value 1, checked if module_kolaysms_admin_new_order
   label entry_admin_new_order

6. Admin new-order template textarea: module_kolaysms_admin_template, rows=3, class=form-control
   help: {{ text_placeholders }}

7. Keep a log:
   hidden module_kolaysms_log_enabled value 0
   checkbox module_kolaysms_log_enabled value 1, checked if module_kolaysms_log_enabled
   label entry_log_enabled

8. Per-status customer templates:
   heading {{ entry_status_templates }}
   help {{ text_placeholders }}
   Loop `{% for status in order_statuses %}`
   Each status has status.id, status.name, status.template
   textarea name="module_kolaysms_status_template[{{ status.id }}]" with the template value, rows=2
   label is status.name

After the main form (still on the page, separate form is OK):

Test SMS card:
- form id="form-test" action="{{ test }}" method="post"
- include hidden user_token if you want, but also we will submit via a simple POST (not ajax required; a normal form post is fine)
- input name="test_phone" placeholder="{{ entry_test_phone }}"
- button button_test
- If test_result is not empty, show an alert (alert-success if test_ok else alert-danger) with {{ test_result }}

Log card:
- heading {{ text_log }}
- form action="{{ clear_log }}" method="post" with button_clear_log (btn-secondary, confirm with text_confirm_clear)
- table table-bordered table-hover
- columns: column_date, column_phone, column_status, column_context, column_message, column_message_id, column_error
- loop `{% for log in logs %}` using log.date_added, log.phone, log.status, log.context, log.message, log.message_id, log.error (all already escaped by the controller; still use {{ }} not |raw)
- if logs is empty: one row with text_no_logs colspan 7

Use only the variables named above plus standard OC ones (header, footer, column_left, breadcrumbs, button_save, button_back). Do not invent extra JS that calls external APIs. Keep the file complete and valid Twig.
