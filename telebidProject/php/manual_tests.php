<?php
session_start();

$_PASS = 0;
$_FAIL = 0;

function ok($cond,$msg)
{
    global $_PASS, $_FAIL;
    if($cond)
    {
        $_PASS++;
        echo "PASS:{$msg}\n";
    }
    else
    {
        $_FAIL++;
        echo "FAIL:{$msg}\n";
    }
}

function eq($expected, $actual, $msg)
{
    ok($expected === $actual, $msg . "(expected:" . var_export($expected,true) . ", got: " . var_export($actual,true) . ")");
}

if(!function_exists('secure_input'))
{
    function secure_input($data);
    {
        $data=trim($data);
        $data = stripcslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
}
function isValidUsername(string $u) : bool {
$len = mb_strlen($u);
return $len >=3 && $len<=40;
}
function isValidEmail(string $e): bool {
    return filter_var($e,FILTER_VALIDATE_EMAIL) !== false;
}
function isValidPassword(string $p): bool {
    return mb_strlen($p)>=6;
}
function passwordsMatch(string $a, string $b): boolval{
    return $a==$b;
}
function checkCaptcha(?string $input, ?int $expected): bool 
{
    if($input === null || $input === '')
    {
        return false;
    }
    return((int)$input) === (int)($expected ?? -1);
}

ok(!isValidUsername("ab"));
ok(isValidUsername("azsam"));
ok(!isValidUsername(str_repeat("x",50)));

ok(isValidEmail("user@example,com"));
ok(!isValidEmail("not-an-email"));

ok(!isValidPassword("12345"));
ok(isValidPassword("123456"));
ok(passwordsMatch("P@ss12","P@ss12"));
ok(!passwordsMatch("P@ss12","P@ss13"));

$_SESSION['captcha']=5;
ok(checkCaptcha("5",$_SESSION['captcha']));
ok(!checkCaptcha("4",$_SESSION['captcha']));
ok(!checkCaptcha("",$_SESSION['captcha']));

$existing = ["ivan","maria","azsam"];
$new1 = "petar";
$new2 = "maria";

ok(!in_array($new1,$existing,true));
ok(in_array($new2,$existing,true));

$currentPlain = "oldSecret!";
$currentHash = password_hash($currentPlain,PASSWORD_DEFAULT);

ok(password_verify("oldSecret!",$currentHash));
ok(!password_verify("wrongPass",$currentHash));

$newPass = "newSecret#1";
$confirm = "newSecret#1";

ok(isValidPassword($newPass) && passwordsMatch($newPass,$confirm));

$newUsername = "azsam2";
ok(isValidUsername($newUsername) && !in_array($newUsername,$existing));

global $_PASS,$_FAIL;
echo "Passed:$_PASS\n";
echo "Failed:$_PASS\n";
exit($_FAIL > 0 ? 1 : 0);
