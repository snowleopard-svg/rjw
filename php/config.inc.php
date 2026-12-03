<?php
// config.inc.php - where the resumes are stored
// All saved resumes live in this one JSON file. PHP creates it the first time saved.
// __DIR__ = the folder this file is in, so the path works no matter where Apache was started.

define("DATAFILE", __DIR__ . "/resumes.json");

require_once __DIR__ . "/db.php";

?>