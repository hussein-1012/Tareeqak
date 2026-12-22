<?php

declare(strict_types=1);

namespace App\Mail\Transport;

use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\MessageConverter;

class SendGridTransport extends AbstractTransport
{
    public function __construct(private readonly string $apiKey)
    {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        $email = MessageConverter::toEmail($message->getOriginalMessage());
        $envelope = $message->getEnvelope();

        $from = $envelope->getSender();
        $fromPayload = ['email' => $from->getAddress()];
        if ($from->getName() !== '') {
            $fromPayload['name'] = $from->getName();
        }

        $personalizations = [
            'to' => array_map(
                fn (Address $addr): array => array_filter([
                    'email' => $addr->getAddress(),
                    'name' => $addr->getName() !== '' ? $addr->getName() : null,
                ]),
                $envelope->getRecipients()
            ),
        ];

        $content = [];
        if ($email->getTextBody()) {
            $content[] = ['type' => 'text/plain', 'value' => (string) $email->getTextBody()];
        }
        if ($email->getHtmlBody()) {
            $content[] = ['type' => 'text/html', 'value' => (string) $email->getHtmlBody()];
        }

        $response = Http::withToken($this->apiKey)
            ->acceptJson()
            ->post('https://api.sendgrid.com/v3/mail/send', [
                'personalizations' => [$personalizations],
                'from' => $fromPayload,
                'subject' => (string) $email->getSubject(),
                'content' => $content,
            ]);

        if ($response->failed()) {
            throw new TransportException(
                'SendGrid API request failed: '.$response->body(),
                $response->status()
            );
        }
    }

    public function __toString(): string
    {
        return 'sendgrid';
    }
}
