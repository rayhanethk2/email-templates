<?php

namespace Tests\Feature;

use App\Mail\ContactMail;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    /**
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'type' => 'urgence',
            'name' => 'Jean Peeters',
            'phone' => '+32 470 12 34 56',
            'email' => 'jean@example.com',
            'city' => 'Gand',
            'service' => 'debouchage-wc-sanitaires',
            'message' => 'WC bouché depuis ce matin.',
            'consent' => '1',
            'website' => '',
        ], $overrides);
    }

    public function test_valid_submission_sends_mail_and_confirms_immediately(): void
    {
        Mail::fake();

        $response = $this->from('/contact')->post('/contact', $this->validPayload());

        $response->assertRedirect('/contact#formulaire')
            ->assertSessionHas('contact_success', 'Jean Peeters');

        Mail::assertSent(ContactMail::class, function (ContactMail $mail) {
            return $mail->hasTo(config('site.contact.mail_to'))
                && $mail->hasReplyTo('jean@example.com')
                && str_contains($mail->envelope()->subject, 'URGENCE')
                && $mail->serviceName === 'Débouchage WC & sanitaires';
        });

        $this->followRedirects($response)->assertSee('Merci Jean Peeters, votre demande est bien reçue.');
    }

    public function test_mail_content_is_rendered(): void
    {
        $mail = new ContactMail($this->validPayload(), 'Inspection caméra');

        $mail->assertSeeInHtml('Jean Peeters');
        $mail->assertSeeInHtml('+32 470 12 34 56');
        $mail->assertSeeInHtml('WC bouché depuis ce matin.');
        $mail->assertSeeInHtml('Inspection caméra');
    }

    public function test_email_and_message_are_optional(): void
    {
        Mail::fake();

        $this->post('/contact', $this->validPayload(['email' => '', 'message' => '', 'city' => '', 'service' => '']))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('contact_success');

        Mail::assertSent(ContactMail::class);
    }

    public function test_validation_errors_are_reported_without_sending(): void
    {
        Mail::fake();

        $response = $this->from('/contact')->post('/contact', [
            'type' => 'nimporte',
            'name' => '',
            'phone' => 'abc',
            'email' => 'pas-un-email',
            'service' => 'inconnu',
        ]);

        $response->assertRedirect('/contact#formulaire')
            ->assertSessionHasErrors(['type', 'name', 'phone', 'email', 'service', 'consent']);

        Mail::assertNothingSent();
    }

    public function test_honeypot_blocks_bots_silently(): void
    {
        Mail::fake();

        $this->post('/contact', $this->validPayload(['website' => 'http://spam.example']))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('contact_success');

        Mail::assertNothingSent();
    }

    public function test_mail_failure_shows_an_error_and_keeps_input(): void
    {
        Mail::shouldReceive('to')->once()->andThrow(new \RuntimeException('SMTP down'));
        $this->withoutExceptionHandling();

        $response = $this->from('/contact')->post('/contact', $this->validPayload());

        $response->assertRedirect('/contact#formulaire')
            ->assertSessionHas('contact_error', true)
            ->assertSessionMissing('contact_success')
            ->assertSessionHasInput('name', 'Jean Peeters');
    }

    public function test_form_is_throttled(): void
    {
        Mail::fake();

        for ($i = 0; $i < 6; $i++) {
            $this->post('/contact', $this->validPayload())->assertRedirect();
        }

        $this->post('/contact', $this->validPayload())->assertStatus(429);
    }

    public function test_contact_pages_render_the_form_with_honeypot(): void
    {
        foreach (['/', '/contact', '/services/inspection-camera', '/zones-d-intervention/gand'] as $uri) {
            $this->get($uri)
                ->assertOk()
                ->assertSee('name="website"', false)
                ->assertSee('action="'.route('contact.send').'"', false);
        }
    }
}
