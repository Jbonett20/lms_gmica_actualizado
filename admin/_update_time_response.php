<?php
include_once('../config/init_db.php');
$reviews_answers = DB::query( "SELECT * FROM ludus_reviews_answer WHERE time_seconds = 0 AND time_response != '00:00'" );
foreach ($reviews_answers as $key => $value) {
    echo "<pre>";
    print_r( $value );
    $time = explode(":", $value['time_response']);
    $suma = intval( $time[0] ) * 60 + intval( $time[1] );
    echo( "segundos ".$suma );
    DB::update( 'ludus_reviews_answer', [
        'time_seconds' => $suma
    ], 'reviews_answer_id = '.$value['reviews_answer_id'] );
    echo "</pre>";
}
