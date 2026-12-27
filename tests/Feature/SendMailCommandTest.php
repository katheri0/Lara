<?php

it('requires Mailtrap credentials and a recipient before sending', function (string $missingSetting, string $expectedOutput) {
    config([
        'services.mailtrap.api_key' => 'test-api-key',
        'services.mailtrap.to_address' => 'recipient@example.com',
        'mail.from.address' => 'hello@example.com',
        'mail.from.name' => 'Laravel',
        'services.mailtrap.category' => 'Integration Test',
        $missingSetting => null,
    ]);

    $this->artisan('send-mail')
        ->expectsOutput($expectedOutput)
        ->assertExitCode(1);
})->with([
    'missing API key' => [
        'services.mailtrap.api_key',
        'Set MAILTRAP_API_KEY in your .env file.',
    ],
    'missing recipient' => [
        'services.mailtrap.to_address',
        'Set a valid MAILTRAP_TO_ADDRESS in your .env file.',
    ],
]);
