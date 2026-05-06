<?php

$email = $_POST['email'];

$fakeDomains = [
    "tempmail.com",
    "10minutemail.com",
    "mailinator.com",
    "guerrillamail.com",
    $fakeDomains = [
    "tempmail.com","10minutemail.com","mailinator.com","guerrillamail.com",
    "trashmail.com","yopmail.com","getnada.com","fakeinbox.com",
    "maildrop.cc","dispostable.com","throwawaymail.com","mailnesia.com",
    "spamgourmet.com","temp-mail.org","sharklasers.com","grr.la",
    "guerrillamailblock.com","pokemail.net","spam4.me","bccto.me",
    "chacuo.net","cool.fr.nf","courriel.fr.nf","jetable.fr.nf",
    "mega.zik.dj","moncourrier.fr.nf","monemail.fr.nf","monmail.fr.nf",
    "speed.1s.fr","courrieltemporaire.com","temporaryemail.net",
    "mytemp.email","fake-mail.ml","tempemail.co","tempmailo.com",
    "emailondeck.com","mintemail.com","trashmail.de","wegwerfmail.de",
    "mail-temporaire.fr","emailfake.com","spambog.com","spambog.de",
    "tempinbox.com","mailcatch.com","mailforspam.com","tempail.com",
    "tempbox.org","inboxkitten.com","dropmail.me","fakebox.org",
    "spamdecoy.net","temporarymail.com","mailimate.com","mailnull.com",
    "getairmail.com","mailzilla.com","spamfree24.org","tempomail.fr",
    "trashdevil.com","emailfake.net","emailfake.org","fakemailgenerator.com",
    "temp-mail.io","moakt.com","luxusmail.org","mytrashmail.com",
    "instant-mail.de","anonymbox.com","tempmailer.com","mailtemp.info",
    "trash-mail.at","trash-mail.com","mail-temp.com","mail-temp.net",
    "throwawaymail.org","tempmailaddress.com","temporaryinbox.com",
    "mailcatcher.net","emailfakebox.com","mailinator.net","mailinator.org",
    "mailinator2.com","mailinator3.com","mailinator4.com","mailinator5.com",
    "mailinator6.com","mailinator7.com","mailinator8.com","mailinator9.com",
    "mailinator10.com","temp-mail.xyz","fakeinbox.net","fakemail.com",
    "spamail.de","spamail.org","spamail.com","trashmail.net",
    "emailtemp.org","mailtemp.net","quickinbox.com","temp-mail.ru"
];
    "fake.com"
    
];

if (filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $domain = explode("@", $email)[1];

    if (in_array($domain, $fakeDomains)) {
        header("Location: danger.php");
        exit();
    } else {
        header("Location: safe.php");
        exit();
    }

} else {
    header("Location: danger.php");
    exit();
}

?>