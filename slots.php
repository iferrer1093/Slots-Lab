<?php
$symbols = ['A', 'B', 'C'];
$totalWinnings = 0;
$spinHistory = [];
$maxSpins = 20;


while ($totalWinnings < 500 && count($spinHistory) < $maxSpins) {
    $spin = '';
    for ($i = 0; $i < 3; $i++) {
        $spin .= $symbols[array_rand($symbols)];
    }


    $payoff = match ($spin) {
    'AAA', 'BBB', 'CCC' => 100,

    'AAB', 'ABA', 'BAA', 'ABB', 'BBA', 'BAB', 'BCC', 'CBC', 'CCB', 'ACC', 'CAC', 'CCA' => 50,

    default => 0
    };


    $totalWinnings += $payoff;
    $spinHistory[] = "$spin Payoff $payoff";
}


foreach ($spinHistory as $spinResult) {
    echo $spinResult . "\n";
}

echo "Final Winnings: $totalWinnings\n";
?>
