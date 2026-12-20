<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class ContactMessagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_stores_the_message_and_emails_the_configured_inbox(): void
    {
        Mail::fake();
        config()->set('mail.contact_notification_email', 'owner@example.test');

        $response = $this->post('/contact', [
            'name' => 'Alex Sender',
            'phone' => '+256 700 123456',
            'message' => 'I would like to discuss a project.',
        ]);

        $response->assertRedirect('/#contact');
        $this->assertDatabaseHas('contacts', [
            'first_name' => 'Alex Sender',
            'email' => null,
            'phone' => '+256 700 123456',
            'message' => 'I would like to discuss a project.',
            'read' => false,
        ]);
        Mail::assertSent(ContactMessageReceived::class, function (ContactMessageReceived $mail): bool {
            return $mail->hasTo('owner@example.test')
                && $mail->contact['phone'] === '+256 700 123456'
                && $mail->contact['first_name'] === 'Alex Sender';
        });
    }

    public function test_contact_messages_are_only_visible_after_inbox_login(): void
    {
        config()->set('services.contact_inbox.password', 'strong-test-password');

        DB::table('contacts')->insert([
            'first_name' => 'Alex',
            'last_name' => 'Sender',
            'email' => 'alex@example.test',
            'phone' => '+256 700 123456',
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
            ->assertSee('+256 700 123456')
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
            'name' => 'Alex',
            'phone' => '+256 700 123456',
            'message' => 'A message that should not be accepted silently.',
        ])->assertStatus(503);

        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_contact_form_requires_a_phone_number(): void
    {
        $this->post('/contact', [
            'name' => 'Alex Sender',
            'message' => 'Please call me back.',
        ])
            ->assertRedirect('/#contact')
            ->assertSessionHasErrors('phone');
    }

    public function test_contact_message_is_saved_and_user_is_not_told_email_was_sent_when_transport_fails(): void
    {
        config()->set('mail.contact_notification_email', 'owner@example.test');
        Mail::shouldReceive('to')
            ->once()
            ->with('owner@example.test')
            ->andThrow(new TransportException('SMTP connection timed out.'));

        $this->post('/contact', [
            'name' => 'Alex Sender',
            'phone' => '+256 700 123456',
            'message' => 'Please call me back.',
        ])
            ->assertRedirect('/#contact')
            ->assertSessionHas('warning')
            ->assertSessionMissing('success');

        $this->assertDatabaseHas('contacts', [
            'first_name' => 'Alex Sender',
            'phone' => '+256 700 123456',
            'message' => 'Please call me back.',
        ]);
    }
}
