<?php
    function calculateAverage($numbers=[10,20,30,40,50]){
        return array_sum($numbers) / count($numbers);
    }
    echo 'The average of the array is : '.calculateAverage($numbers=[10,20,30,40,50]);
?>