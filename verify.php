<?php

$secret = "6Lc488AsAAAAAKyH1pLA-UcOWIBFgmEsC0UobGIQ";
$response = $_POST['g-recaptcha-response'];

$verify = file_get_contents(
  "https://www.google.com/recaptcha/api/siteverify?secret=" 
  . $secret . "&response=" . $response
);

$result = json_decode($verify);

if ($result->success) {
  echo "認証成功！";
} else {
  echo "認証失敗...";
}

?>
