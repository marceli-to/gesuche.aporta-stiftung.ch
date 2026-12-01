<?php

return [

  /*
  |--------------------------------------------------------------------------
  | Company name
  |--------------------------------------------------------------------------
  |
  */

  'company' => env('APORTA_COMPANY_NAME', 'à Porta Stiftung'),

  /*
  |--------------------------------------------------------------------------
  | E-Mail settings
  |--------------------------------------------------------------------------
  |
  */

  'email' => [
    'from' => env('APORTA_MAIL_FROM', 'marcel@jamon.digital'),
    'recipient' => env('APORTA_MAIL_RECIPIENT', 'm@marceli.to'),
    'bcc' => env('APORTA_MAIL_BCC', 'm@marceli.to'),
    'recipient_test' => env('APORTA_MAIL_RECIPIENT_TEST', 'm@marceli.to')
  ],

  /*
  |--------------------------------------------------------------------------
  | Password protection for the public application form (/formular)
  |--------------------------------------------------------------------------
  |
  | Set APORTA_FORM_PASSWORD=true in .env to require a password before the
  | form can be filled in. Passwords are managed in
  | storage/app/application-passwords.json.
  |
  */

  'form_password' => (bool) env('APORTA_FORM_PASSWORD', false),

  /*
  |--------------------------------------------------------------------------
  | Public application form open for new applications
  |--------------------------------------------------------------------------
  |
  | Set APORTA_FORM_OPEN=false in .env to close the form: /formular shows the
  | homepage and new submissions are refused. Edit links keep working.
  |
  */

  'form_open' => (bool) env('APORTA_FORM_OPEN', true),

  /*
  |--------------------------------------------------------------------------
  | Edit link for submitted applications
  |--------------------------------------------------------------------------
  |
  | Number of hours an edit link stays valid after it is sent.
  |
  */

  'edit_link_hours' => (int) env('APORTA_EDIT_LINK_HOURS', 48),

  /*
  |--------------------------------------------------------------------------
  | Domain
  |--------------------------------------------------------------------------
  |
  */

  'domain' => env('APORTA_DOMAIN', 'https://gesuche.aporta-stiftung.ch'),

  /*
  |--------------------------------------------------------------------------
  | Chunk size for cron jobs
  |--------------------------------------------------------------------------
  |
  */

  'cron_chunk_size' => 3,
]
?>