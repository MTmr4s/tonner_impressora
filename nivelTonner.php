<?php
header('Content-Type: application/json');

$printers = [
    ["ip" => "0.0.0.0", "nome" => "EXP..."] //Ip da impressora que deseja monitorar e tambem um nome de onde pode colocar está impressora.
               

    
];

$result = [];

foreach ($printers as $printer) {
    $ip = $printer["ip"];
    $nome = $printer["nome"];

    // OID nível atual
    $oid_level = "1.3.6.1.2.1.43.11.1.1.9.1.1";
    // OID capacidade máxima
    $oid_max   = "1.3.6.1.2.1.43.11.1.1.8.1.1";

    $level = @snmpget($ip, "public", $oid_level);
    $max   = @snmpget($ip, "public", $oid_max);

    if ($level !== false && $max !== false) {
        $level = (int)preg_replace('/[^0-9\-]/', '', $level);
        $max   = (int)preg_replace('/[^0-9\-]/', '', $max);

        if ($level >= 0 && $max > 0) {
            $toner_percent = round(($level / $max) * 100, 1);
        } else {
            $toner_percent = null; // sem info
        }
    } else {
        $toner_percent = null;
    }

    $result[] = [
        "ip" => $ip,
        "nome" => $nome,
        "toner" => $toner_percent
    ];
}

echo json_encode($result);