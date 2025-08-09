<?php

require_once "dbConfig.php";
require_once "classes/StudentRepo.php";
require_once "classes/Student.php";

$repo = new StudentRepo;

print_r($repo->readAll());

?>