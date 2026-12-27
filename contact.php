<?php
$to      = "bilal@adeptecom.co";
$subject = "Free TikTok Shop audit request from adeptecom.co";

if ($_SERVER["REQUEST_METHOD"] !== "POST") { header("Location: index.html"); exit; }
if (!empty($_POST["company_url"])) { header((isset($_POST["src"]) && $_POST["src"]==="lp") ? "Location: thanks.html" : "Location: index.html?sent=1#contact"); exit; }

function clean($k){ return isset($_POST[$k]) ? trim(strip_tags($_POST[$k])) : ""; }

$name=clean("name"); $brand=clean("brand");
$email=filter_var(clean("email"), FILTER_SANITIZE_EMAIL);
$whatsapp=clean("whatsapp"); $plan=clean("plan"); $market=clean("market"); $message=clean("message"); $shop=clean("shop");
$src=clean("src"); $revenue=clean("revenue"); $tts=clean("tts");
$utm=array(); foreach(array("utm_source","utm_medium","utm_campaign","utm_term","utm_content","gclid","fbclid","landing") as $k){ $v=clean($k); if($v!==""){ $utm[]=str_pad($k.":",14).$v; } }
$isLP = ($src==="lp");
$back = $isLP ? "free-audit.html" : "index.html";
if ($message==="") { $message="(no message)"; }

if ($name==="" || $email==="" || !filter_var($email, FILTER_VALIDATE_EMAIL) || ($isLP && ($brand==="" || $shop===""))) {
    header("Location: $back?error=1".($isLP ? "#form" : "#contact")); exit;
}

// Spam screen. Real visitors' browsers report how long the page was open (_el, set by main.js).
// Bots that post straight to this file send nothing, so they are dropped silently and logged.
$el = (int)clean("_el");
if ($el < 1200) {
    try {
        require_once __DIR__ . "/lead-backup.php";
        backup_spam(array("src"=>($isLP ? "ad-landing" : "site"), "name"=>$name, "email"=>$email, "brand"=>$brand, "message"=>$message, "reason"=>"no-js-or-too-fast", "el"=>$el));
    } catch (Throwable $e) { }
    header($isLP ? "Location: thanks.html?x=1" : "Location: index.html?sent=2#contact");
    exit;
}
// Browser-submitted but spammy pitches still arrive, tagged so you can filter them.
$flag = "";
if (preg_match('~(free trial|targeted visitors|vantovo|alexa, and siri|voice-based|share our available packages|visitors a day|partner sites)~i', $message) || preg_match_all('~https?://|www\.~i', $message) >= 2) { $flag = "[Likely spam] "; }

$body  = "New TikTok Shop enquiry from the Adeptecom website\n";
$body .= "----------------------------------------\n";
$body .= "Name:      $name\n";
$body .= "Brand:     $brand\n";
$body .= "Email:     $email\n";
$body .= "WhatsApp:  $whatsapp\n";
$body .= "Package:   $plan\n";
$body .= "Market:    $market\n";
$body .= "Shop/URL:  $shop\n";
if ($isLP) { $body .= "Revenue:   $revenue\n"; $body .= "TikTok Shop: $tts\n"; }
if (count($utm)) { $body .= "---- Source ----\n".implode("\n",$utm)."\n"; }
$body .= "----------------------------------------\n";
$body .= "Message:\n$message\n";

$headers  = "From: Adeptecom Website <bilal@adeptecom.co>\r\n";
$hname = str_replace(array("\r","\n","<",">"), "", $name);
$headers .= "Reply-To: $hname <$email>\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

if ($isLP) { $subject = "[AD LEAD] ".$subject; }
$subject = $flag . $subject;
require_once __DIR__ . "/mailer.php";
$sent = false; $via = "smtp";
try { $sent = smtp_send_lead($to, $subject, $body, "bilal@adeptecom.co", "Adeptecom Website", $hname, $email); } catch (Throwable $e) { $sent = false; }
if (!$sent) { $via = "php-mail"; $sent = @mail($to, $subject, $body, $headers); }
try {
    require_once __DIR__ . "/lead-backup.php";
    backup_lead(array("src"=>($isLP ? "ad-landing" : "site"), "name"=>$name, "email"=>$email, "brand"=>$brand, "whatsapp"=>$whatsapp, "plan"=>$plan, "market"=>$market, "shop"=>$shop, "revenue"=>$revenue, "tiktok_shop_status"=>$tts, "message"=>$message, "attribution"=>implode(" | ", $utm), "via"=>$via), $sent, $body, $subject, $headers);
} catch (Throwable $e) { }
if ($sent) { header($isLP ? "Location: thanks.html" : "Location: index.html?sent=1#contact"); }
else { header("Location: $back?error=1".($isLP ? "#form" : "#contact")); }
exit;
