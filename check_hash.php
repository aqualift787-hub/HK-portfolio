<?php
$hash = '$2y$10$GEB3Uqp76XuW4RIgG82R9uXbTLym0u5m7BSwUdX46kdgbdn2Ji6li';
$candidates = ['admin','password','123456','admin123','hammad','hammad123','12345678','secret','welcome','portfolio','123456789','demo','pass123'];
foreach ($candidates as $pw) {
    echo $pw . ' => ' . (password_verify($pw, $hash) ? 'match' : 'no') . PHP_EOL;
}
