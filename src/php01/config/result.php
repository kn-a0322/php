<?php
$username = htmlspecialchars($_POST['username'], ENT_QUOTES);
print "ご注文ありがとうございます。" . $username . "様ですね"."<br />";

$choice = htmlspecialchars($_POST['choice'], ENT_QUOTES);
print "ご希望の商品は" . $choice . "セットですね" . "<br />";

$number = htmlspecialchars($_POST['number'], ENT_QUOTES);
print "ご注文数は" . $number . "ですね" . "<br />";