<?php
// Sends form emails through the real mailbox (authenticated SMTP) so they reach the inbox.
// The mailbox password is NOT stored in this repo (it is public). It lives in a private file
// outside the website folder: ../mail-password.txt (one line: the bilal@adeptecom.co mailbox password).
// If that file is missing or SMTP fails, we fall back to PHP's built-in mail().

function smtp_read($fp) {
    $data = "";
    while (($line = fgets($fp, 515)) !== false) {
        $data .= $line;
        if (strlen($line) < 4 || $line[3] === " ") { break; }
    }
    return $data;
}
function smtp_cmd($fp, $cmd, $okPrefixes) {
    if ($cmd !== null) { fwrite($fp, $cmd . "\r\n"); }
    $resp = smtp_read($fp);
    foreach ($okPrefixes as $p) { if (strpos($resp, (string)$p) === 0) { return true; } }
    return false;
}

function smtp_send_lead($to, $subject, $body, $fromEmail, $fromName, $replyName, $replyEmail) {
    $passFile = __DIR__ . "/../mail-password.txt";
    if (!@is_readable($passFile)) { return false; }
    $pass = trim((string)@file_get_contents($passFile));
    if ($pass === "") { return false; }

    $fp = @stream_socket_client("ssl://smtp.hostinger.com:465", $errno, $errstr, 12);
    if (!$fp) { return false; }
    stream_set_timeout($fp, 12);
    $ok = false;
    do {
        if (strpos(smtp_read($fp), "220") !== 0) { break; }
        if (!smtp_cmd($fp, "EHLO adeptecom.co", array(250))) { break; }
        if (!smtp_cmd($fp, "AUTH LOGIN", array(334))) { break; }
        if (!smtp_cmd($fp, base64_encode($fromEmail), array(334))) { break; }
        if (!smtp_cmd($fp, base64_encode($pass), array(235))) { break; }
        if (!smtp_cmd($fp, "MAIL FROM:<$fromEmail>", array(250))) { break; }
        if (!smtp_cmd($fp, "RCPT TO:<$to>", array(250, 251))) { break; }
        if (!smtp_cmd($fp, "DATA", array(354))) { break; }
        $h  = "Date: " . date("r") . "\r\n";
        $h .= "From: =?UTF-8?B?" . base64_encode($fromName) . "?= <$fromEmail>\r\n";
        $h .= "To: <$to>\r\n";
        $h .= "Reply-To: =?UTF-8?B?" . base64_encode($replyName) . "?= <$replyEmail>\r\n";
        $h .= "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\n";
        $h .= "Message-ID: <" . bin2hex(random_bytes(10)) . "@adeptecom.co>\r\n";
        $h .= "MIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n";
        $msg = $h . "\r\n" . chunk_split(base64_encode($body), 76, "\r\n") . "\r\n.";
        if (!smtp_cmd($fp, $msg, array(250))) { break; }
        $ok = true;
        @fwrite($fp, "QUIT\r\n");
    } while (false);
    @fclose($fp);
    return $ok;
}
