<?php
require 'vendor/autoload.php';

    $client = new MongoDB\Client("mongodb://localhost:27017");


    $collection = $client->company->employee;
  

    $admin=$client->company->admin;
   


    ?>