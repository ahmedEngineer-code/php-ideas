<?php


$seating_list =  [
    ["A1", "A2", "A3", "A4"],
    ["B1", "B2", "B3", "B4"],
    ["C1", "C2", "C3", "C4"]
];

echo "X : seat is taken" . "\n\n";

for ($row = 0; $row < count($seating_list); $row++) {
    echo "Row : " .$row . "\n";
    for($seat = 0; $seat < count($seating_list[$row]); $seat++) {
        $seat_per_row = $seating_list[$row][$seat];
        if($seat_per_row == "-") {
            $seat_per_row = "X";
        }
        echo $seat_per_row . "\t";
    }
    echo "\n";
}
?>