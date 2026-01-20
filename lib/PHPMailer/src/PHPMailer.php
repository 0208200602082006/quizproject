<?php

namespace PHPMailer\PHPMailer;

/**
 * PHPMailer - PHP email creation and transport class.
 *
 * @author Marcus Bointon <phpmailer@synchromedia.co.uk>
 */
class PHPMailer
{
    public $Host = 'localhost';
    public $Port = 25;
    public $SMTPAuth = false;
    public $Username = '';
    public $Password = '';
    public $SMTPSecure = '';
    public $SMTPDebug = 0;
    public $Debugoutput = 'echo';
    public $Mailer = 'mail';
    public $From = 'root@localhost';
    public $FromName = 'Root User';
    public $Subject = '';
    public $Body = '';
    public $AltBody = '';
    public $CharSet = 'iso-8859-1';
    public $ContentType = 'text/plain';
    public $Encoding = '8bit';
    public $ErrorInfo = '';
    public $WordWrap = 0;
    public $isHTML = false;

    protected $to = [];
    protected $cc = [];
    protected $bcc = [];
    protected $ReplyTo = [];
    protected $all_recipients = [];
    protected $smtp = null;

    const ENCRYPTION_STARTTLS = 'tls';
    const ENCRYPTION_SMTPS = 'ssl';
    const CRLF = "\r\n";

    /**
     * Constructor.
     */
    public function __construct($exceptions = null)
    {
        $this->exceptions = (bool) $exceptions;
    }

    /**
     * Add a "To" address.
     */
    public function addAddress($address, $name = '')
    {
        $this->to[] = [$address, $name];
        $this->all_recipients[$address] = true;
    }

    /**
     * Add a "CC" address.
     */
    public function addCC($address, $name = '')
    {
        $this->cc[] = [$address, $name];
        $this->all_recipients[$address] = true;
    }

    /**
     * Add a "BCC" address.
     */
    public function addBCC($address, $name = '')
    {
        $this->bcc[] = [$address, $name];
        $this->all_recipients[$address] = true;
    }

    /**
     * Add a "Reply-To" address.
     */
    public function addReplyTo($address, $name = '')
    {
        $this->ReplyTo[] = [$address, $name];
    }

    /**
     * Set email format to HTML.
     */
    public function isHTML($isHtml = true)
    {
        if ($isHtml) {
            $this->ContentType = 'text/html';
        } else {
            $this->ContentType = 'text/plain';
        }
    }

    /**
     * Set From address.
     */
    public function setFrom($address, $name = '', $auto = true)
    {
        $this->From = $address;
        $this->FromName = $name;
    }

    /**
     * Send the email.
     */
    public function send()
    {
        try {
            if ($this->Mailer === 'smtp') {
                return $this->smtpSend();
            } else {
                return $this->mailSend();
            }
        } catch (Exception $e) {
            $this->ErrorInfo = $e->getMessage();
            return false;
        }
    }

    /**
     * Send via SMTP.
     */
    protected function smtpSend()
    {
        if (!$this->smtp) {
            $this->smtp = new SMTP();
        }

        $this->smtp->do_debug = $this->SMTPDebug;
        $this->smtp->Debugoutput = $this->Debugoutput;

        if (!$this->smtp->connect($this->Host, $this->Port, 30)) {
            throw new Exception('SMTP connect() failed.');
        }

        if (!$this->smtp->hello(gethostname())) {
            throw new Exception('SMTP hello() failed.');
        }

        if ($this->SMTPSecure === self::ENCRYPTION_STARTTLS) {
            if (!$this->smtp->startTLS()) {
                throw new Exception('SMTP startTLS() failed.');
            }
        }

        if ($this->SMTPAuth && !$this->smtp->authenticate($this->Username, $this->Password)) {
            throw new Exception('SMTP authenticate() failed.');
        }

        if (!$this->smtp->mail($this->From)) {
            throw new Exception('SMTP mail() failed.');
        }

        foreach (array_keys($this->all_recipients) as $address) {
            if (!$this->smtp->recipient($address)) {
                throw new Exception('SMTP recipient() failed.');
            }
        }

        if (!$this->smtp->data($this->createMessage())) {
            throw new Exception('SMTP data() failed.');
        }

        if (!$this->smtp->quit()) {
            throw new Exception('SMTP quit() failed.');
        }

        return true;
    }

    /**
     * Send via PHP mail().
     */
    protected function mailSend()
    {
        $to = implode(', ', array_map(function($addr) {
            return $addr[1] ? $addr[1] . ' <' . $addr[0] . '>' : $addr[0];
        }, $this->to));

        $headers = $this->createHeader();

        return mail($to, $this->Subject, $this->Body, $headers);
    }

    /**
     * Create message headers.
     */
    protected function createHeader()
    {
        $result = '';

        $result .= 'MIME-Version: 1.0' . self::CRLF;
        $result .= 'Content-type: ' . $this->ContentType . '; charset=' . $this->CharSet . self::CRLF;
        $result .= 'From: ' . $this->FromName . ' <' . $this->From . '>' . self::CRLF;

        if (!empty($this->ReplyTo)) {
            $replyTo = implode(', ', array_map(function($addr) {
                return $addr[1] ? $addr[1] . ' <' . $addr[0] . '>' : $addr[0];
            }, $this->ReplyTo));
            $result .= 'Reply-To: ' . $replyTo . self::CRLF;
        }

        if (!empty($this->cc)) {
            $cc = implode(', ', array_map(function($addr) {
                return $addr[1] ? $addr[1] . ' <' . $addr[0] . '>' : $addr[0];
            }, $this->cc));
            $result .= 'Cc: ' . $cc . self::CRLF;
        }

        if (!empty($this->bcc)) {
            $bcc = implode(', ', array_map(function($addr) {
                return $addr[1] ? $addr[1] . ' <' . $addr[0] . '>' : $addr[0];
            }, $this->bcc));
            $result .= 'Bcc: ' . $bcc . self::CRLF;
        }

        return $result;
    }

    /**
     * Create the message body.
     */
    protected function createMessage()
    {
        $message = $this->createHeader();
        $message .= self::CRLF . $this->Body;

        return $message;
    }

    /**
     * Close SMTP connection.
     */
    public function smtpClose()
    {
        if ($this->smtp) {
            $this->smtp->quit();
            $this->smtp->close();
        }
    }

    /**
     * Destructor.
     */
    public function __destruct()
    {
        $this->smtpClose();
    }
}
