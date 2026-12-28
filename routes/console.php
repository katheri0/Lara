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



