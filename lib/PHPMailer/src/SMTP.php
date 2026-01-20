<?php

namespace PHPMailer\PHPMailer;

/**
 * PHPMailer SMTP class.
 *
 * @author Brent R. Matzelle
 */
class SMTP
{
    /**
     * The PHPMailer SMTP version number.
     *
     * @var string
     */
    const VERSION = '6.8.0';

    /**
     * SMTP line break constant.
     *
     * @var string
     */
    const LE = "\r\n";

    /**
     * The SMTP port to use if one is not specified.
     *
     * @var int
     */
    const DEFAULT_PORT = 25;

    /**
     * The maximum line length allowed by RFC 5321 section 4.5.3.1.6,
     * *excluding* a trailing CRLF break.
     *
     * @see https://tools.ietf.org/html/rfc5321#section-4.5.3.1.6
     *
     * @var int
     */
    const MAX_LINE_LENGTH = 998;

    /**
     * The maximum line length allowed for replies in RFC 5321 section 4.5.3.1.5,
     * *including* a trailing CRLF break.
     *
     * @see https://tools.ietf.org/html/rfc5321#section-4.5.3.1.5
     *
     * @var int
     */
    const MAX_REPLY_LENGTH = 512;

    /**
     * Debug level for no output.
     *
     * @var int
     */
    const DEBUG_OFF = 0;

    /**
     * Debug level to show client -> server messages.
     *
     * @var int
     */
    const DEBUG_CLIENT = 1;

    /**
     * Debug level to show client -> server and server -> client messages.
     *
     * @var int
     */
    const DEBUG_SERVER = 2;

    /**
     * Debug level to show connection status, client -> server and server -> client messages.
     *
     * @var int
     */
    const DEBUG_CONNECTION = 3;

    /**
     * Debug level to show all messages.
     *
     * @var int
     */
    const DEBUG_LOWLEVEL = 4;

    /**
     * The last transaction ID used in the session.
     *
     * @var int
     */
    private $last_smtp_transaction_id = 0;

    /**
     * The socket for the server connection.
     *
     * @var ?resource
     */
    protected $smtp_conn;

    /**
     * Error information, if any, for the last SMTP command.
     *
     * @var array
     */
    protected $error = [
        'error' => '',
        'detail' => '',
        'smtp_code' => '',
        'smtp_code_ex' => '',
    ];

    /**
     * The reply the server sent to us for HELO.
     * If null, no HELO string has yet been received.
     *
     * @var string|null
     */
    protected $helo_rply;

    /**
     * The set of SMTP extensions sent in reply to EHLO command.
     * Indexes of the array are extension names.
     * Value is the extension string.
     *
     * @var array
     */
    protected $server_caps;

    /**
     * The most recent reply received from the server.
     *
     * @var string
     */
    protected $last_reply = '';

    /**
     * Output debugging info via a user-selected method.
     *
     * @var string|callable
     */
    public $do_debug;

    /**
     * How to handle debug output.
     * Options:
     * * `echo` Output plain-text as-is, appropriate for CLI
     * * `html` Output escaped, line breaks converted to `<br>`, appropriate for browser output
     * * `error_log` Output to error log as configured in php.ini
     *
     * Alternatively, you can provide a callable expecting two params: a message string and the debug level:
     *
     * ```php
     * $smtp->Debugoutput = function($str, $level) {echo "debug level $level; message: $str";};
     * ```
     *
     * @var string|callable
     */
    public $Debugoutput = 'echo';

    /**
     * Whether we are in debug mode.
     *
     * @var int
     */
    public $do_debug = self::DEBUG_OFF;

    /**
     * The function/method to use for debugging output.
     * Options: 'echo', 'html' or 'error_log'
     *
     * @var string
     */
    public $Debugoutput = 'echo';

    /**
     * Whether to use VERP.
     *
     * @var bool
     */
    public $do_verp = false;

    /**
     * The timeout value for connection, in seconds.
     * Default of 5 minutes (300sec) is from RFC2821 section 4.5.3.2.
     * This needs to be quite high to function correctly with hosts using greetdelay as an anti-spam measure.
     *
     * @var int
     */
    public $Timeout = 300;

    /**
     * How many times to retry when a command fails.
     *
     * @var int
     */
    public $Timelimit = 30;

    /**
     * Patterns to extract an SMTP transaction id from reply to a DATA command.
     * The first capture group in each regex will be used as the ID.
     *
     * @var string[]
     */
    protected $smtp_transaction_id_patterns = [
        'exim' => '/[\d]{3} OK id=(.*)/',
        'sendmail' => '/[\d]{3} (\d+.\d+.\d+) Message/',
        'postfix' => '/[\d]{3} (\d+\.\d+\.\d+) (\w{6}-\w{6}-\w{2})/',
        'Microsoft_ESMTP' => '/[0-9]{3} [2.0.0] Message-ID <(.*)>/',
        'Amazon_SES' => '/[\d]{3} (\w{6}-\w{6}-\w{2}) Message/',
        'SendGrid' => '/[\d]{3} (\w{6}-\w{6}-\w{2}) Message/',
    ];

    /**
     * The last transaction ID issued in response to a DATA command,
     * if one was detected.
     *
     * @var string
     */
    protected $last_smtp_transaction_id;

    /**
     * The username for SMTP authentication.
     *
     * @var string
     */
    public $Username = '';

    /**
     * The password for SMTP authentication.
     *
     * @var string
     */
    public $Password = '';

    /**
     * The auth type for SMTP authentication.
     * Valid types: CRAM-MD5, LOGIN, PLAIN, XOAUTH2, attempted in that order if not specified.
     *
     * @var string
     */
    public $AuthType = '';

    /**
     * The SMTP server hostname.
     *
     * @var string
     */
    public $Host = 'localhost';

    /**
     * The SMTP server port number.
     *
     * @var int
     */
    public $Port = 25;

    /**
     * The type of encryption to use on the SMTP connection.
     * Options are "", "ssl" or "tls".
     *
     * @var string
     */
    public $SMTPSecure = '';

    /**
     * Whether to enable TLS encryption automatically if a server supports it,
     * even if `SMTPSecure` is not set to 'tls'.
     * Be aware that in PHP >= 5.6 this requires that the server's certificates are valid.
     *
     * @var bool
     */
    public $SMTPAutoTLS = true;

    /**
     * Whether to keep the SMTP connection open after each message.
     * If this is set to true then the connection will remain open after a send,
     * and closing the connection will require an explicit call to quit().
     * This is not very practical for most users as there are still rogue
     * MTA's in the world which do not close the connection correctly.
     *
     * @var bool
     */
    public $SMTPKeepAlive = false;

    /**
     * Whether to use SMTP authentication.
     * Uses the Username and Password properties.
     *
     * @var bool
     */
    public $SMTPAuth = false;

    /**
     * SMTP class debug output mode.
     * Debug output level.
     * Options:
     * * SMTP::DEBUG_OFF (`0`) No output
     * * SMTP::DEBUG_CLIENT (`1`) Client commands
     * * SMTP::DEBUG_SERVER (`2`) Client commands and server responses
     * * SMTP::DEBUG_CONNECTION (`3`) As DEBUG_SERVER plus connection status
     * * SMTP::DEBUG_LOWLEVEL (`4`) Low-level data output, all messages
     *
     * @var int
     */
    public $SMTPDebug = 0;

    /**
     * How to handle debug output.
     * Options:
     * * `echo` Output plain-text as-is, appropriate for CLI
     * * `html` Output escaped, line breaks converted to `<br>`, appropriate for browser output
     * * `error_log` Output to error log as configured in php.ini
     *
     * Alternatively, you can provide a callable expecting two params: a message string and the debug level:
     *
     * ```php
     * $smtp->Debugoutput = function($str, $level) {echo "debug level $level; message: $str";};
     * ```
     *
     * @var string|callable
     */
    public $Debugoutput = 'echo';

    /**
     * The function/method to use for debugging output.
     * Options: 'echo', 'html' or 'error_log'
     *
     * @var string
     */
    public $Debugoutput = 'echo';

    /**
     * Constructor.
     */
    public function __construct()
    {
        $this->smtp_conn = null;
        $this->error = [
            'error' => '',
            'detail' => '',
            'smtp_code' => '',
            'smtp_code_ex' => '',
        ];
        $this->server_caps = null;
        $this->last_reply = '';
    }

    /**
     * Connect to an SMTP server.
     *
     * @param string $host    SMTP server IP or host name
     * @param int    $port    The port number to connect to
     * @param int    $timeout How long to wait for the connection to open
     * @param array  $options An array of options for stream_context_create()
     *
     * @return bool
     */
    public function connect($host, $port = null, $timeout = 30, $options = [])
    {
        // Clear errors to avoid confusion
        $this->error = [
            'error' => '',
            'detail' => '',
            'smtp_code' => '',
            'smtp_code_ex' => '',
        ];

        // Make sure we are __not__ connected
        if ($this->connected()) {
            // Already connected, generate error
            $this->error = [
                'error' => 'Already connected to a server',
                'detail' => '',
                'smtp_code' => '',
                'smtp_code_ex' => '',
            ];

            return false;
        }

        if (empty($port)) {
            $port = self::DEFAULT_PORT;
        }

        // Connect to the SMTP server
        $this->error = [
            'error' => '',
            'detail' => '',
            'smtp_code' => '',
            'smtp_code_ex' => '',
        ];

        $socket_context = stream_context_create($options);
        $this->smtp_conn = @stream_socket_client(
            $host . ':' . $port,
            $errno,
            $errstr,
            $timeout,
            STREAM_CLIENT_CONNECT,
            $socket_context
        );

        // Verify we connected properly
        if (empty($this->smtp_conn)) {
            $this->error = [
                'error' => 'Failed to connect to server',
                'detail' => $errstr,
                'smtp_code' => '',
                'smtp_code_ex' => '',
            ];
            $this->edebug(
                'SMTP ERROR: ' . $this->error['error'] . ': ' . $errstr,
                self::DEBUG_CLIENT
            );

            return false;
        }

        $this->edebug('Connection: opened', self::DEBUG_CONNECTION);

        // Get any announcement
        $this->last_reply = $this->get_lines();
        $this->edebug('SERVER -> CLIENT: ' . $this->last_reply, self::DEBUG_SERVER);
        $code = (int) substr($this->last_reply, 0, 3);

        if ($code !== 220) {
            $this->error = [
                'error' => 'Connection failed',
                'detail' => $this->last_reply,
                'smtp_code' => $code,
                'smtp_code_ex' => '',
            ];
            $this->edebug(
                'SMTP ERROR: ' . $this->error['error'] . ': ' . $this->last_reply,
                self::DEBUG_CLIENT
            );
            $this->close();

            return false;
        }

        return true;
    }

    /**
     * Initiate a TLS (encrypted) session.
     *
     * @return bool
     */
    public function startTLS()
    {
        if (!$this->sendCommand('STARTTLS', 'STARTTLS', 220)) {
            return false;
        }

        // Begin encrypted connection
        if (!stream_socket_enable_crypto(
            $this->smtp_conn,
            true,
            STREAM_CRYPTO_METHOD_TLS_CLIENT
        )) {
            return false;
        }

        return true;
    }

    /**
     * Perform SMTP authentication.
     * Must be run after hello().
     *
     * @param string $username The user name
     * @param string $password The password
     * @param string $authtype The auth type (CRAM-MD5, LOGIN, PLAIN, XOAUTH2)
     * @param OAuth  $OAuth    An optional OAuth instance for XOAUTH2 authentication
     *
     * @return bool True if successfully authenticated
     */
    public function authenticate(
        $username,
        $password,
        $authtype = null,
        $OAuth = null
    ) {
        if (empty($authtype)) {
            $authtype = $this->AuthType;
        }

        if (empty($authtype)) {
            $authtype = 'LOGIN';
        }

        switch ($authtype) {
            case 'PLAIN':
                // Start authentication
                if (!$this->sendCommand('AUTH', 'AUTH PLAIN', 334)) {
                    return false;
                }
                // Send encoded username & password
                if (!$this->sendCommand(
                    'User & Password',
                    base64_encode("\0" . $username . "\0" . $password),
                    235
                )) {
                    return false;
                }
                break;
            case 'LOGIN':
                // Start authentication
                if (!$this->sendCommand('AUTH', 'AUTH LOGIN', 334)) {
                    return false;
                }
                // Send encoded username
                if (!$this->sendCommand('Username', base64_encode($username), 334)) {
                    return false;
                }
                // Send encoded password
                if (!$this->sendCommand('Password', base64_encode($password), 235)) {
                    return false;
                }
                break;
            case 'CRAM-MD5':
                // Start authentication
                if (!$this->sendCommand('AUTH CRAM-MD5', 'AUTH CRAM-MD5', 334)) {
                    return false;
                }
                // Get the challenge
                $challenge = base64_decode(substr($this->last_reply, 4));

                // Build response
                $response = $username . ' ' . $this->hmac($challenge, $password);

                // Send encoded credentials
                if (!$this->sendCommand('Username', base64_encode($response), 235)) {
                    return false;
                }
                break;
            default:
                $this->error = [
                    'error' => 'Authentication method "' . $authtype . '" is not supported',
                    'detail' => '',
                    'smtp_code' => '',
                    'smtp_code_ex' => '',
                ];
                $this->edebug('SMTP ERROR: ' . $this->error['error'], self::DEBUG_CLIENT);

                return false;
        }

        return true;
    }

    /**
     * Calculate an MD5 HMAC hash.
     * Works like hash_hmac('md5', $data, $key) in case that function is not available.
     *
     * @param string $data The data to hash
     * @param string $key  The key to hash with
     *
     * @return string
     */
    protected function hmac($data, $key)
    {
        if (function_exists('hash_hmac')) {
            return hash_hmac('md5', $data, $key);
        }

        // The following borrowed from
        // http://php.net/manual/en/function.mhash.php#27225

        // RFC 2104 HMAC implementation for php.
        // Creates an md5 HMAC.
        // Eliminates the need to install mhash to compute a HMAC
        // by Lance Rushing

        $b = 64; // byte length for md5
        if (strlen($key) > $b) {
            $key = pack('H*', md5($key));
        }
        $key = str_pad($key, $b, chr(0x00));
        $ipad = str_pad('', $b, chr(0x36));
        $opad = str_pad('', $b, chr(0x5c));
        $k_ipad = $key ^ $ipad;
        $k_opad = $key ^ $opad;

        return md5($k_opad . pack('H*', md5($k_ipad . $data)));
    }

    /**
     * Check connection state.
     *
     * @return bool True if connected
     */
    public function connected()
    {
        if (is_resource($this->smtp_conn)) {
            $sock_status = stream_get_meta_data($this->smtp_conn);
            if ($sock_status['eof']) {
                // The socket is valid but we are not connected
                $this->edebug(
                    'SMTP NOTICE: EOF caught while checking if connected',
                    self::DEBUG_CLIENT
                );
                $this->close();

                return false;
            }

            return true; // everything looks good
        }

        return false;
    }

    /**
     * Close the socket and clean up the state of the class.
     * Don't use this function without first trying to use QUIT.
     *
     * @return void
     */
    public function close()
    {
        $this->error = [
            'error' => '',
            'detail' => '',
            'smtp_code' => '',
            'smtp_code_ex' => '',
        ];
        $this->server_caps = null;
        $this->last_reply = '';
        $this->helo_rply = null;
        if (is_resource($this->smtp_conn)) {
            // Close the connection and cleanup
            fclose($this->smtp_conn);
            $this->smtp_conn = null;
            $this->edebug('Connection: closed', self::DEBUG_CONNECTION);
        }
    }

    /**
     * Send an SMTP DATA command.
     * Issues a data command and sends the msg_data to the server,
     * finalizing the mail transaction. $msg_data is the message
     * that is to be sent with the headers. Each header needs to be
     * on a single line followed by a <CRLF> with the message headers
     * and the message body being separated by an additional <CRLF>.
     *
     * Implements RFC 5321: DATA <CRLF>
     *
     * @param string $msg_data Message data to send
     *
     * @return bool
     */
    public function data($msg_data)
    {
        // This will use the standard timelimit
        if (!$this->sendCommand('DATA', 'DATA', 354)) {
            return false;
        }

        /* The server is ready to accept data!
         * According to rfc5321 section 4.1.1.4, if the 'DATA' command
         * fails, we should try to send a QUIT and close the connection.
         * But since we already know the server is in a data-accepting
         * state, we should just send the QUIT and close the connection.
         */

        /* RFC 5321 section 4.3.2. states that the last CRLF of the DATA
         * command should be followed by a CRLF, and that it is part of the
         * message. So we add an extra one.
         */
        $msg_data .= static::LE . '.';

        if (!$this->sendCommand('DATA END', $msg_data, 250)) {
            return false;
        }

        return true;
    }

    /**
     * Send an SMTP HELO or EHLO command.
     * Used to identify the sending server to the receiving server.
     * This makes sure that client and server are in a known state.
     *
     * @param string $host The server to connect to
     *
     * @return bool
     */
    public function hello($host = '')
    {
        // Try extended hello first (RFC 5321 gives extended hello priority)
        return $this->sendHello('EHLO', $host) or $this->sendHello('HELO', $host);
    }

    /**
     * Send an SMTP HELO or EHLO command.
     * Low-level implementation used by hello().
     *
     * @param string $hello The HELO string
     * @param string $host  The hostname to say we are
     *
     * @return bool
     */
    protected function sendHello($hello, $host)
    {
        $noerror = $this->sendCommand($hello, $hello . ' ' . $host, 250);
        $this->helo_rply = $this->last_reply;
        if ($noerror) {
            $this->parseHelloFields($hello);
        } else {
            $this->server_caps = null;
        }

        return $noerror;
    }

    /**
     * Parse a reply to HELO/EHLO command to discover server extensions.
     * In case of HELO, the only parameter that can be discovered is a server name.
     *
     * @param string $type `HELO` or `EHLO`
     */
    protected function parseHelloFields($type)
    {
        $this->server_caps = [];
        $lines = explode("\n", $this->helo_rply);

        foreach ($lines as $n => $s) {
            // First 4 chars contain response code followed by - or space
            $s = trim(substr($s, 4));
            if (empty($s)) {
                continue;
            }
            $fields = explode(' ', $s);
            if (!empty($fields)) {
                if (!$n) {
                    $name = $type;
                    $fields = $fields[0];
                } else {
                    $name = array_shift($fields);
                    switch ($name) {
                        case 'SIZE':
                            $fields = ($fields ? $fields[0] : 0);
                            break;
                        case 'AUTH':
                            $fields = ($fields ? $fields : ['LOGIN', 'PLAIN']);
                            break;
                        default:
                            $fields = ($fields ? $fields[0] : true);
                    }
                }
                $this->server_caps[$name] = $fields;
            }
        }
    }

    /**
     * Send an SMTP MAIL command.
     * Starts a mail transaction from the email address specified in
     * $from. Returns true if successful or false otherwise. If True
     * the mail transaction is started and then one or more recipient
     * commands may be called followed by a data command.
     *
     * Implements RFC 5321: MAIL <CRLF>
     *
     * @param string $from Source address of this message
     *
     * @return bool
     */
    public function mail($from)
    {
        $useVerp = ($this->do_verp ? ' XVERP' : '');

        return $this->sendCommand(
            'MAIL FROM',
            'MAIL FROM:<' . $from . '>' . $useVerp,
            250
        );
    }

    /**
     * Send an SMTP QUIT command.
     * Closes the socket if there is no error or the $close_on_error argument is true.
     *
     * Implements RFC 5321: QUIT <CRLF>
     *
     * @param bool $close_on_error Should the connection close if an error occurs?
     *
     * @return bool
     */
    public function quit($close_on_error = true)
    {
        $noerror = $this->sendCommand('QUIT', 'QUIT', 221);
        $err = $this->error; // Save any error
        if ($noerror || $close_on_error) {
            $this->close();
            $this->error = $err; // Restore any error from the quit command
        }

        return $noerror;
    }

    /**
     * Send an SMTP RCPT command.
     * Sets the TO argument to $toaddr.
     * Returns true if the recipient was accepted false if it was rejected.
     *
     * Implements RFC 5321: RCPT <CRLF>
     *
     * @param string $address The address the message is being sent to
     *
     * @return bool
     */
    public function recipient($address)
    {
        return $this->sendCommand(
            'RCPT TO',
            'RCPT TO:<' . $address . '>',
            [250, 251]
        );
    }

    /**
     * Send an SMTP RSET command.
     * Abort any transaction that is currently in progress.
     *
     * Implements RFC 5321: RSET <CRLF>
     *
     * @return bool True on success
     */
    public function reset()
    {
        return $this->sendCommand('RSET', 'RSET', 250);
    }

    /**
     * Send a command to an SMTP server and check its return code.
     *
     * @param string    $command       The command name - not sent to the server
     * @param string    $commandstring The actual command to send
     * @param int|array $expect        One or more expected integer success codes
     *
     * @return bool True on success
     */
    protected function sendCommand($command, $commandstring, $expect)
    {
        if (!$this->connected()) {
            $this->error = [
                'error' => 'Called ' . $command . ' without being connected',
                'detail' => '',
                'smtp_code' => '',
                'smtp_code_ex' => '',
            ];
            $this->edebug(
                'SMTP ERROR: ' . $this->error['error'],
                self::DEBUG_CLIENT
            );

            return false;
        }

        // Reject line breaks in all commands
        if (strpos($commandstring, "\n") !== false || strpos($commandstring, "\r") !== false) {
            $this->error = [
                'error' => 'Command "' . $command . '" contained line breaks',
                'detail' => '',
                'smtp_code' => '',
                'smtp_code_ex' => '',
            ];
            $this->edebug(
                'SMTP ERROR: ' . $this->error['error'],
                self::DEBUG_CLIENT
            );

            return false;
        }

        $this->client_send($commandstring . static::LE, $command);

        $this->last_reply = $this->get_lines();
        // Fetch SMTP code and possible error code explanation
        $matches = [];
        if (preg_match('/^([0-9]{3})([ -])(.*)$/m', $this->last_reply, $matches)) {
            $code = (int) $matches[1];
            $code_ex = (count($matches) > 2 ? $matches[2] : ''); // The - or space
            $detail = (count($matches) > 3 ? $matches[3] : ''); // The rest of the line
        } else {
            // Fallback to simple parsing if regex fails
            $code = (int) substr($this->last_reply, 0, 3);
            $code_ex = (strlen($this->last_reply) > 4) ? substr($this->last_reply, 3, 1) : '';
            $detail = (strlen($this->last_reply) > 5) ? substr($this->last_reply, 4) : '';
        }

        $this->edebug('SERVER -> CLIENT: ' . $this->last_reply, self::DEBUG_SERVER);

        if (!in_array($code, (array) $expect, true)) {
            $this->error = [
                'error' => $command . ' command failed',
                'detail' => $detail,
                'smtp_code' => $code,
                'smtp_code_ex' => $code_ex,
            ];
            $this->edebug(
                'SMTP ERROR: ' . $this->error['error'] . ': ' . $this->last_reply,
                self::DEBUG_CLIENT
            );

            return false;
        }

        $this->error = [
            'error' => '',
            'detail' => '',
            'smtp_code' => $code,
            'smtp_code_ex' => $code_ex,
        ];

        return true;
    }

    /**
     * Send a command to the SMTP server with the correct encoding.
     *
     * @param string $string The string to send
     * @param string $command The command name (used for debugging)
     *
     * @return void
     */
    private function client_send($string, $command = '')
    {
        $this->edebug("CLIENT -> SERVER: $string", self::DEBUG_CLIENT);
        // If the string is long, break it into smaller chunks
        $chunks = $this->chunkString($string);
        foreach ($chunks as $chunk) {
            if ($this->do_debug >= self::DEBUG_CONNECTION) {
                // Show transmission trace
                $this->edebug("CHUNK: " . $chunk, self::DEBUG_LOWLEVEL);
            }
            fwrite($this->smtp_conn, $chunk);
        }
    }

    /**
     * Break a string into chunks for transmission.
     *
     * @param string $string The string to break
     *
     * @return array The chunks
     */
    private function chunkString($string)
    {
        $chunks = [];
        $length = strlen($string);
        $chunk_size = static::MAX_LINE_LENGTH;
        $offset = 0;
        while ($offset < $length) {
            $chunk = substr($string, $offset, $chunk_size);
            $chunks[] = $chunk;
            $offset += $chunk_size;
        }

        return $chunks;
    }

    /**
     * Read the SMTP server's response.
     * Either before eof or socket timeout occurs.
     *
     * @return string
     */
    private function get_lines()
    {
        // If the connection is bad, give up straight away
        if (!is_resource($this->smtp_conn)) {
            return '';
        }
        $data = '';
        $endtime = 0;
        stream_set_timeout($this->smtp_conn, $this->Timeout);
        if ($this->Timelimit > 0) {
            $endtime = time() + $this->Timelimit;
        }
        $selR = [$this->smtp_conn];
        $selW = null;
        while (is_resource($this->smtp_conn) && !feof($this->smtp_conn)) {
            // Must pass vars in here as params are by reference
            if (!stream_select($selR, $selW, $selW, $this->Timelimit)) {
                $this->edebug(
                    'SMTP ERROR: select timed-out in get_lines()',
                    self::DEBUG_LOWLEVEL
                );
                break;
            }
            // Since we are not using the user's  timeout we need to check here
            if ($endtime && time() > $endtime) {
                $this->edebug(
                    'SMTP ERROR: get_lines() timed-out (' . $this->Timeout . ' seconds)',
                    self::DEBUG_LOWLEVEL
                );
                break;
            }
            $str = @fgets($this->smtp_conn, self::MAX_REPLY_LENGTH);
            $this->edebug('SMTP INBOUND: "' . trim($str) . '"', self::DEBUG_LOWLEVEL);
            $data .= $str;
            // If response is only 3 chars (not valid, but RFC5321 says it must be handled),
            // or 4th character is a space or a line break char, we are done reading, break the loop.
            // String array access is a micro-optimisation over strlen
            if (!isset($str[3]) || $str[3] === ' ' || $str[3] === "\r" || $str[3] === "\n") {
                break;
            }
            // Continue until we get a complete response or timeout
        }

        return $data;
    }

    /**
     * Enable or disable VERP address generation.
     *
     * @param bool $enabled
     */
    public function setVerp($enabled = false)
    {
        $this->do_verp = $enabled;
    }

    /**
     * Get VERP address generation mode.
     *
     * @return bool
     */
    public function getVerp()
    {
        return $this->do_verp;
    }

    /**
     * Set error messages and codes.
     *
     * @param string $message      The error message
     * @param string $detail       Further detail on the error
     * @param string $smtp_code    An associated SMTP error code
     * @param string $smtp_code_ex Extended SMTP code
     */
    protected function setError($message, $detail = '', $smtp_code = '', $smtp_code_ex = '')
    {
        $this->error = [
            'error' => $message,
            'detail' => $detail,
            'smtp_code' => $smtp_code,
            'smtp_code_ex' => $smtp_code_ex,
        ];
    }

    /**
     * Get the current error.
     *
     * @return array
     */
    public function getError()
    {
        return $this->error;
    }

    /**
     * Get the last reply from the server.
     *
     * @return string
     */
    public function getLastReply()
    {
        return $this->last_reply;
    }

    /**
     * Write to the debug output.
     *
     * @param string $str   Debug output
     * @param int    $level Debug level
     *
     * @return void
     */
    protected function edebug($str, $level = 0)
    {
        if ($level > $this->do_debug) {
            return;
        }
        // Is this a call to edebug() from inside the SMTP class?
        if ($this->Debugoutput instanceof \Closure) {
            $this->Debugoutput->call($this, $str, $level);
        } else {
            switch ($this->Debugoutput) {
                case 'error_log':
                    // Don't output, just log
                    error_log($str);
                    break;
                case 'html':
                    // Cleans up output a bit for a better looking, HTML-safe output
                    echo gmdate('Y-m-d H:i:s') . ':' . htmlentities(
                        preg_replace('/[\r\n]+/', '', $str),
                        ENT_QUOTES,
                        'UTF-8'
                    ) . "<br>\n";
                    break;
                case 'echo':
                default:
                    // Normalize line breaks
                    $str = preg_replace('/\r\n|\r/ms', "\n", $str);
                    echo gmdate('Y-m-d H:i:s') . "\t" . str_replace(
                        "\n",
                        "\n\t\t\t\t\t\t\t\t",
                        trim($str)
                    ) . "\n";
            }
        }
    }

    /**
     * Get the current debug output mode.
     *
     * @return string
     */
    public function getDebugOutput()
    {
        return $this->Debugoutput;
    }

    /**
     * Set the debug output mode.
     *
     * @param string $mode
     */
    public function setDebugOutput($mode)
    {
        $this->Debugoutput = $mode;
    }

    /**
     * Get the current debug level.
     *
     * @return int
     */
    public function getDebugLevel()
    {
        return $this->do_debug;
    }

    /**
     * Set the debug level.
     *
     * @param int $level
     */
    public function setDebugLevel($level = 0)
    {
        $this->do_debug = $level;
    }

    /**
     * Get the current timeout value.
     *
     * @return int
     */
    public function getTimeout()
    {
        return $this->Timeout;
    }

    /**
     * Set the timeout value.
     *
     * @param int $timeout
     */
    public function setTimeout($timeout = 0)
    {
        $this->Timeout = $timeout;
    }
}
