<?php

namespace Fantasytravel\Mailtester;

use RuntimeException;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

/**
 * Helper to send a raw email to the SMTP server defined by MAIL_HOST / MAIL_PORT.
 *
 * The trait keeps its historical name, but SwiftMailer is abandoned so the
 * messages are now built and sent with Symfony Mailer (shipped with Laravel 9+).
 */
trait InteractsWithSwiftEmailer
{
    private $emailMessage = null;

    public function sendMail()
    {
        if (is_null($this->emailMessage)) {
            throw new RuntimeException('You need to create the message first and chain it.');
        }

        $mailer = new Mailer(new EsmtpTransport((string) getenv('MAIL_HOST'), (int) getenv('MAIL_PORT')));

        try {
            $mailer->send($this->emailMessage);
        } catch (TransportExceptionInterface $e) {
            throw new RuntimeException('Can\'t send the Email message', 0, $e);
        }

        $this->emailMessage = null;
    }

    public function buildMailMessage(array $options)
    {
        $options = $this->setDefaults($options);

        // Make sure Body exists
        if (!array_key_exists('body', $options)) {
            throw new RuntimeException('You really need to set the body');
        }

        $message = (new Email())
            ->subject($options['subject'])
            ->from(...$this->toAddresses($options['from']))
            ->to(...$this->toAddresses($options['to']))
            ->cc(...$this->toAddresses($options['cc']))
            ->bcc(...$this->toAddresses($options['bcc']));

        if (stripos((string) $options['contentType'], 'html') !== false) {
            $message->html($options['body']);
        } else {
            $message->text($options['body']);
        }

        $this->emailMessage = $message;

        return $this;
    }

    /**
     * Accepts the address formats SwiftMailer used to accept:
     * 'me@test.gr', ['me@test.gr', ...] or ['me@test.gr' => 'My Name', ...]
     *
     * @param  string|array  $addresses
     * @return Address[]
     */
    private function toAddresses($addresses)
    {
        $result = [];

        foreach ((array) $addresses as $key => $value) {
            $result[] = is_string($key) ? new Address($key, (string) $value) : new Address($value);
        }

        return $result;
    }

    private function setDefaults($options)
    {
        $defaults = [
            'from' => ['fromtest@test.gr' => 'FromTester'],
            'to' => ['totest@test.gr' => 'ToTester'],
            'subject' => 'Testing Email',
            'contentType' => 'text/html',
            'cc' => [],
            'bcc' => []
        ];

        foreach ($defaults as $key => $value) {
            if (!array_key_exists($key, $options)) {
                $options[$key] = $value;
            }
        }

        return $options;
    }
}
