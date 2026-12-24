<?php echo '<br>save bolloo';

dd($_POST);
// extract($_POST); // extract ашиглахын оронд security-тэй функцээр дамжуулж авах хэрэгтэй.

$username        = post('username');
$userpassword    = post('userpassword');
$confirmpassword = post('confirmpassword');
$phone           = post('phone', 8);
$email           = post('email');
$errors          = [];
// Хэрэглэгчийн нэр шаардлага хангаж буй эсэх
$usernameLengthRequiremnt = 3;
if (mb_strlen($username) < $usernameLengthRequiremnt) {
    $errors[] = "Хэрэглэгчийн нэрийн урт дор хаяж {$usernameLengthRequiremnt} үсгээс тогтоно";
}
// Ийм утастай хэрэглэгч бүртгэлтэй эсэх
_select($stmt, $count, "select count(*) from users where phone = ?", 'i', [$phone], $numberOfPhone);
_fetch($stmt);
if ($numberOfPhone > 0) {
    $errors[] = "$phone утасны дугаар аль хэдийн бүртгэгдсэн байна. Та нууц үгээ мартсан бол сэргээж болно.";
}

// Ийм имэйл тэй хэрэглэгч бүртгэлтэй эсэх
_select($stmt, $count, "select count(*) from users where email = ?", 's', [$email], $numberOfEmail);
_fetch($stmt);
if ($numberOfEmail > 0) {
    $errors[] = "$email имэйл хаяг аль хэдийн бүртгэгдсэн байна.";
}

// Нууц үгүүд хоорондоо таарч буй эсэх
if ($userpassword != $confirmpassword) {
    $errors[] = "Нууц үгнүүд хоорондоо таарахгүй байна";
}
//Ямарч алдаагүй бол баазад бүртгэнэ.
if (sizeof($errors) == 0) {
    $success = _exec("insert into users set name =?, password=?, phone =?,email=?",
        'ssss',
        [$username, $userpassword, $phone, $email],
        $count
    );
    redirect("/home");

} else {
    dd($errors);
}
