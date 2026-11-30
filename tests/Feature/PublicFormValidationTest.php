<?php

namespace Tests\Feature;

use Anhskohbo\NoCaptcha\NoCaptcha;
use App\Http\Middleware\VerifyCsrfToken;
use App\Models\ContactForm;
use App\Models\Lead;
use Illuminate\Support\Facades\Event;
use Laravel\Telescope\Telescope;
use Mockery;
use Tests\TestCase;

class PublicFormValidationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->app->detectEnvironment(fn () => 'testing');
        config(['app.env' => 'testing', 'telescope.enabled' => false]);
        Telescope::stopRecording();
        $this->withoutMiddleware(VerifyCsrfToken::class);

        $captcha = Mockery::mock(NoCaptcha::class);
        $captcha->shouldReceive('verifyResponse')->andReturnTrue();
        $this->app->instance('captcha', $captcha);
    }

    public function test_quote_form_requires_every_field(): void
    {
        $this->postJson(route('quote_requests'), [
            'g-recaptcha-response' => 'valid-token',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'name',
                'email',
                'phone',
                'destination_country',
                'destination_port',
                'address',
                'city',
                'comments',
            ]);
    }

    public function test_quote_form_rejects_invalid_phone_numbers_and_countries(): void
    {
        foreach (['abc', '12345', '+12345', str_repeat('9', 26)] as $phone) {
            $payload = $this->validQuote();
            $payload['phone'] = $phone;

            $this->postJson(route('quote_requests'), $payload)
                ->assertUnprocessable()
                ->assertJsonValidationErrors('phone');
        }

        foreach (['Atlantis', ['Japan']] as $country) {
            $payload = $this->validQuote();
            $payload['destination_country'] = $country;

            $this->postJson(route('quote_requests'), $payload)
                ->assertUnprocessable()
                ->assertJsonValidationErrors('destination_country');
        }
    }

    public function test_quote_form_accepts_a_complete_valid_payload(): void
    {
        Event::listen('eloquent.saving: '.Lead::class, fn () => false);

        $this->postJson(route('quote_requests'), $this->validQuote())
            ->assertStatus(400)
            ->assertJsonPath('success', false);
    }

    public function test_quote_form_rejects_a_failed_captcha(): void
    {
        $captcha = Mockery::mock(NoCaptcha::class);
        $captcha->shouldReceive('verifyResponse')->andReturnFalse();
        $this->app->instance('captcha', $captcha);

        $this->postJson(route('quote_requests'), $this->validQuote())
            ->assertUnprocessable()
            ->assertJsonValidationErrors('g-recaptcha-response');
    }

    public function test_contact_form_requires_every_required_field(): void
    {
        $this->postJson(route('submit_requests'), [
            'g-recaptcha-response' => 'valid-token',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'phone', 'message']);
    }

    public function test_contact_form_enforces_database_lengths_and_valid_phone_numbers(): void
    {
        $payload = $this->validContact();
        $payload['name'] = str_repeat('a', 41);
        $payload['email'] = str_repeat('a', 29).'@example.com';
        $payload['phone'] = '12345';
        $payload['package'] = str_repeat('p', 71);

        $this->postJson(route('submit_requests'), $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'phone', 'package']);
    }

    public function test_contact_form_accepts_a_complete_valid_payload(): void
    {
        Event::listen('eloquent.saving: '.ContactForm::class, fn () => false);

        $this->postJson(route('submit_requests'), $this->validContact())
            ->assertStatus(400)
            ->assertJsonPath('success', false);
    }

    private function validQuote(): array
    {
        return [
            'name' => 'Quote Customer',
            'email' => 'quote@example.com',
            'phone' => '+12025550123',
            'destination_country' => 'Japan',
            'destination_port' => 'Yokohama',
            'address' => '1 Example Street',
            'city' => 'Tokyo',
            'comments' => 'Please prepare a quote.',
            'g-recaptcha-response' => 'valid-token',
        ];
    }

    private function validContact(): array
    {
        return [
            'name' => 'Contact Customer',
            'email' => 'contact@example.com',
            'phone' => '+12025550123',
            'message' => 'Please send more information.',
            'g-recaptcha-response' => 'valid-token',
        ];
    }
}
