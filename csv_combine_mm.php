<?php
    $fridayFile = [
        ['G301','Ctrl Alt Defeat', 4],
        ['G302', 'Roll, Run, Repeat', 6]
        ];

    $file = fopen('weekend_games.csv', 'w');

    foreach($fridayFile as $friday){
        fputcsv($file, $friday);
    }

    fclose($file);

    $saturdayFile = [
        ['G303', 'Settlers of Cache', 3],
        ['G304', 'Ticket to Reboot', 5]
        ];

    $file = fopen('weekend_games.csv', 'a');

    foreach($saturdayFile as $saturday){
        fputcsv($file, $saturday);
    }

    fclose($file);
?>