<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormClosedTest extends TestCase
{
  use RefreshDatabase;

  public function test_form_is_shown_while_open()
  {
    config(['client.form_open' => true]);
    $this->get('/formular')->assertOk();
  }

  public function test_closed_form_redirects_to_the_homepage()
  {
    config(['client.form_open' => false]);
    $this->get('/formular')->assertRedirect(route('home'));
  }

  public function test_closed_form_refuses_submissions_before_validation()
  {
    config(['client.form_open' => false]);
    $this->postJson('/form/submit', [])->assertForbidden();
  }
}
