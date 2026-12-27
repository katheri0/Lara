<?php

use App\Mail\Jobposted;
// use Illuminate\Console\Command;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
// use Mailtrap\Helper\ResponseHelper;
// use Mailtrap\MailtrapClient;
// use Mailtrap\Mime\MailtrapEmail;
// use Symfony\Component\Mime\Address;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Artisan::command('send-mail', function () {
//     $apiKey = config('services.mailtrap.api_key');
//     $toAddress = config('services.mailtrap.to_address');
//     $fromAddress = config('mail.from.address');
//     $fromName = config('mail.from.name');
//     $category = config('services.mailtrap.category');

//     if (! is_string($apiKey) || trim($apiKey) === '') {
//         $this->error('Set MAILTRAP_API_KEY in your .env file.');

//         return Command::FAILURE;
//     }

//     if (! is_string($toAddress) || filter_var($toAddress, FILTER_VALIDATE_EMAIL) === false) {
//         $this->error('Set a valid MAILTRAP_TO_ADDRESS in your .env file.');

//         return Command::FAILURE;
//     }

//     if (! is_string($fromAddress) || filter_var($fromAddress, FILTER_VALIDATE_EMAIL) === false) {
//         $this->error('Set MAIL_FROM_ADDRESS to a valid address on your verified Mailtrap sending domain.');

//         return Command::FAILURE;
//     }

//     if (! is_string($fromName) || ! is_string($category) || trim($category) === '') {
//         $this->error('Check MAIL_FROM_NAME and MAILTRAP_CATEGORY in your .env file.');

//         return Command::FAILURE;
//     }

//     $mailable = new Jobposted();
//     $html = $mailable->render();
//     $subject = $mailable->envelope()->subject;

//     if (! is_string($subject) || trim($subject) === '') {
//         $this->error('The Jobposted mailable must define a subject.');

//         return Command::FAILURE;
//     }

//     $email = (new MailtrapEmail())
//         ->from(new Address($fromAddress, $fromName))
//         ->to(new Address($toAddress))
//         ->subject($subject)
//         ->category($category)
//         ->text(trim(strip_tags($html)))
//         ->html($html);

//     $response = MailtrapClient::initSendingEmails(apiKey: $apiKey)->send($email);

//     $this->line(json_encode(ResponseHelper::toArray($response), JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
//     $this->info('Mailtrap accepted the email.');
// })->purpose('Send the Jobposted email through Mailtrap');

