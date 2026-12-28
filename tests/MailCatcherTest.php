<?php

namespace Fantasytravel\Mailtester;

use Orchestra\Testbench\TestCase;
use PHPUnit\Framework\Attributes\Test;

class MailCatcherTest extends TestCase
{
    use InteractsWithMailCatcher;

    #[Test]
    public function EmailFoundInInbox()
    {
        $this->buildMailMessage(['body' => 'testmeup!'])->sendMail();

        $this->assertEmailIsSent('Email was send');
    }

    #[Test]
    public function CleanMessagesClearsTheInbox()
    {
        $this->buildMailMessage(['body' => 'testmeup!'])->sendMail();
        $this->cleanEmailMessages();

        $this->assertEmpty($this->getEmailMessages());
    }

    #[Test]
    public function getAllMessagesFromInbox()
    {
        $this->cleanEmailMessages();
        $this->buildMailMessage(['body' => 'test1'])->sendMail();
        $this->buildMailMessage(['body' => 'test2'])->sendMail();
        $this->buildMailMessage(['body' => 'test3'])->sendMail();

        $this->assertCount(3, $this->getEmailMessages());
    }

    #[Test]
    public function canGrabOnlyLastEmailFromInbox()
    {
        $this->cleanEmailMessages();
        $this->buildMailMessage(['subject' => 'Test 1', 'body' => 'test'])->sendMail();
        $this->buildMailMessage(['subject' => 'Test 2', 'body' => 'test'])->sendMail();

        $this->assertEquals('Test 2', $this->getEmailLastMessage()->subject);
    }

    #[Test]
    public function canGrabOnlyFirstEmailFromInbox()
    {
        $this->cleanEmailMessages();
        $this->buildMailMessage(['subject' => 'Test 1', 'body' => 'test'])->sendMail();
        $this->buildMailMessage(['subject' => 'Test 2', 'body' => 'test'])->sendMail();

        $this->assertEquals('Test 1', $this->getEmailFirstMessage()->subject);
    }

    #[Test]
    public function canGrabCertainNthEmailFromInbox()
    {
        $this->cleanEmailMessages();
        $this->buildMailMessage(['subject' => 'Test 1', 'body' => 'test'])->sendMail();
        $this->buildMailMessage(['subject' => 'Test 2', 'body' => 'test'])->sendMail();
        $this->buildMailMessage(['subject' => 'Test 3', 'body' => 'test'])->sendMail();

        $this->assertEquals('Test 2', $this->getEmailMessage(2)->subject);
    }


    #[Test]
    public function firstEmailSubjectContainsString()
    {
        $this->cleanEmailMessages();
        $this->buildMailMessage(['subject' => 'Test target 1', 'body' => 'test'])->sendMail();
        $this->buildMailMessage(['subject' => 'Test 2', 'body' => 'test'])->sendMail();

        $this::assertEmailFirstSubjectContains('target');
    }

    #[Test]
    public function lastEmailSubjectContainsString()
    {
        $this->cleanEmailMessages();
        $this->buildMailMessage(['subject' => 'Test 1', 'body' => 'test'])->sendMail();
        $this->buildMailMessage(['subject' => 'Test target 2', 'body' => 'test'])->sendMail();

        $this->assertEmailLastSubjectContains('target');
    }

    #[Test]
    public function nthEmailSubjectContainsString()
    {
        $this->cleanEmailMessages();
        $this->buildMailMessage(['subject' => 'Test 1', 'body' => 'test'])->sendMail();
        $this->buildMailMessage(['subject' => 'Test target 2', 'body' => 'test'])->sendMail();
        $this->buildMailMessage(['subject' => 'Test 3', 'body' => 'test'])->sendMail();

        $this->assertEmailNthSubjectContains('target', 2);
    }

    #[Test]
    public function EmailSubjectIsEqualWithString()
    {
        $this->cleanEmailMessages();
        $this->buildMailMessage(['subject' => 'Test 1', 'body' => 'test'])->sendMail();
        $this->buildMailMessage(['subject' => 'Test 2', 'body' => 'test'])->sendMail();
        $this->buildMailMessage(['subject' => 'Test 3', 'body' => 'test'])->sendMail();

        $this->assertEmailFirstSubjectEquals('Test 1');
        $this->assertEmailNthSubjectEquals('Test 2', 2);
        $this->assertEmailLastSubjectEquals('Test 3');
    }

    #[Test]
    public function EmailHtmlBodyContainsString()
    {
        $this->cleanEmailMessages();
        $this->buildMailMessage(['subject' => 'Test 1', 'body' => 'test1 body'])->sendMail();
        $this->buildMailMessage(['subject' => 'Test 2', 'body' => 'test2 body'])->sendMail();
        $this->buildMailMessage(['subject' => 'Test 3', 'body' => 'test3 body'])->sendMail();

        $this->assertEmailFirstHtmlContains('test1 body');
        $this->assertEmailNthHtmlContains('test2 body', 2);
        $this->assertEmailLastHtmlContains('test3 body');
    }

    #[Test]
    public function EmailTextBodyContainsString()
    {
        $this->cleanEmailMessages();
        $this->buildMailMessage([
            'subject' => 'Test 1',
            'body' => 'test1 textbody',
            'contentType' => 'txt'
        ])->sendMail();
        $this->buildMailMessage([
            'subject' => 'Test 2',
            'body' => 'test2 textbody',
            'contentType' => 'txt'
        ])->sendMail();
        $this->buildMailMessage([
            'subject' => 'Test 3',
            'body' => 'test3 textbody',
            'contentType' => 'txt'
        ])->sendMail();

        $this->assertEmailFirstTextContains('test1 textbody');
        $this->assertEmailNthTextContains('test2 textbody', 2);
        $this->assertEmailLastTextContains('test3 textbody');
    }

    #[Test]
    public function emailSenderIsEqualToString()
    {
        $this->cleanEmailMessages();
        $this->buildMailMessage(['from' => ['test1@test.gr'=>'Tester1'], 'body' => 'test1 body'])->sendMail();
        $this->buildMailMessage(['from' => ['test2@test.gr'=>'Tester2'], 'body' => 'test2 body'])->sendMail();
        $this->buildMailMessage(['from' => ['test3@test.gr'=>'Tester3'], 'body' => 'test3 body'])->sendMail();

        $this->assertEmailFirstSenderEquals('test1@test.gr');
        $this->assertEmailNthSenderEquals('test2@test.gr', 2);
        $this->assertEmailLastSenderEquals('test3@test.gr');
    }

    #[Test]
    public function emailRecipientContainsString()
    {
        $this->cleanEmailMessages();
        $this->buildMailMessage(['to' => ['test1@test.gr'=>'Tester1'], 'body' => 'test1 body'])->sendMail();
        $this->buildMailMessage(['to' => ['test2@test.gr'=>'Tester2'], 'body' => 'test2 body'])->sendMail();
        $this->buildMailMessage(['to' => ['test3@test.gr'=>'Tester3'], 'body' => 'test3 body'])->sendMail();

        $this->assertEmailFirstRecipientsContain('test1@test.gr');
        $this->assertEmailNthRecipientsContain('test2@test.gr', 2);
        $this->assertEmailLastRecipientsContain('test3@test.gr');
    }

    #[Test]
    public function emailCcContainsEmail()
    {
        $this->cleanEmailMessages();
        $this->buildMailMessage(['cc' => ['test1@test.gr'=>'Tester1'], 'body' => 'test1 body'])->sendMail();
        $this->buildMailMessage(['cc' => ['test2@test.gr'=>'Tester2'], 'body' => 'test2 body'])->sendMail();
        $this->buildMailMessage(['cc' => ['test3@test.gr'=>'Tester3'], 'body' => 'test3 body'])->sendMail();

        $this->assertEmailFirstCcContain('test1@test.gr');
        $this->assertEmailNthCcContain('test2@test.gr', 2);
        $this->assertEmailLastCcContain('test3@test.gr');
    }

    #[Test]
    public function emailBccContainsEmail()
    {
        $this->cleanEmailMessages();
        $this->buildMailMessage(['bcc'=> ['testbcc1@test.gr'=>'Tester1'], 'body' => 'test1 body'])->sendMail();
        $this->buildMailMessage(['bcc' => ['testbcc2@test.gr'=>'Tester2'], 'body' => 'test2 body'])->sendMail();
        $this->buildMailMessage(['bcc' => ['testbcc3@test.gr'=>'Tester3'], 'body' => 'test3 body'])->sendMail();

        $this->assertEmailFirstBccContain('testbcc1@test.gr');
        $this->assertEmailNthtBccContain('testbcc2@test.gr', 2);
        $this->assertEmailLastBccContain('testbcc3@test.gr');
    }

    /**
     * Define environment setup.
     *
     * @param  \Illuminate\Foundation\Application  $app
     * @return void
     */
    protected function getEnvironmentSetUp($app)
    {
        $app['config']->set('mailtester.url', 'http://localhost:1080');
        putenv("MAIL_HOST=localhost");
        putenv("MAIL_PORT=1025");
    }
}
