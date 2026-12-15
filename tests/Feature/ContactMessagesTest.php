<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactMessagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_stores_the_message_and_emails_the_configured_inbox(): void
    {
        Mail::fake();
        config()->set('mail.contact_notification_email', 'owner@example.test');

        $response = $this->post('/contact', [
            'first_name' => 'Alex',
            'last_name' => 'Sender',
            'email' => 'alex@example.test',
            'subject' => 'Project inquiry',
            'message' => 'I would like to discuss a project.',
        ]);

        $response->assertRedirect('/');
        $this->assertDatabaseHas('contacts', [
            'first_name' => 'Alex',
            'email' => 'alex@example.test',
            'message' => 'I would like to discuss a project.',
            'read' => false,
        ]);
        Mail::assertSent(ContactMessageReceived::class, function (ContactMessageReceived $mail): bool {
            return $mail->hasTo('owner@example.test')
                && $mail->contact['email'] === 'alex@example.test';
        });
    }

    public function test_contact_messages_are_only_visible_after_inbox_login(): void
    {
        config()->set('services.contact_inbox.password', 'strong-test-password');

        DB::table('contacts')->insert([
            'first_name' => 'Alex',
            'last_name' => 'Sender',
            'email' => 'alex@example.test',
            'subject' => 'Project inquiry',
            'message' => 'Please contact me about a project.',
            'read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->get(route('messages.index'))
            ->assertRedirect(route('messages.login'));

        $this->post(route('messages.authenticate'), [
            'password' => 'strong-test-password',
        ])->assertRedirect(route('messages.index'));

        $this->get(route('messages.index'))
            ->assertOk()
            ->assertSee('Please contact me about a project.')
            ->assertSee('New');

        $this->assertDatabaseHas('contacts', [
            'email' => 'alex@example.test',
            'read' => true,
        ]);
    }

    public function test_contact_message_is_not_saved_without_a_notification_address(): void
    {
        config()->set('mail.contact_notification_email', null);

        $this->post('/contact', [
            'first_name' => 'Alex',
            'email' => 'alex@example.test',
            'message' => 'A message that should not be accepted silently.',
        ])->assertStatus(503);

        $this->assertDatabaseCount('contacts', 0);
    }
}
