<?php

$p = 'orange';
$s = 'NsxUt51YVzK4dFeVJOj';
$d = $p.$s;
for ($i = 0; $i < 20; $i++) {
    $d = hash('sha512', $d);
}
$expected = 'f777c545bf9844faaa5f3b129e77e4199539793d907e397ddc97d1bb747a30d402201bd11ed9ca0eaecbf3b9652b314aa919d65904c64d4169e0e1ac1c526a4';
echo ($d === $expected ? 'OK' : 'FAIL')."\n";
echo $d."\n";
