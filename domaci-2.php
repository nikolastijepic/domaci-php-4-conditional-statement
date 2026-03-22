<?php

$sat = date("H");

if ($sat >= 5 && $sat < 12) {
    echo "Jutro";
} else if ($sat >= 12 && $sat < 20) {
    echo "Dan";
} else if ($sat >= 20 || $sat < 5) {
    echo "Noc";
}

?>