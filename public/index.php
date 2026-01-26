<?php
// public/index.php

if (!session_id()) {
    session_start();
}
require_once dirname(__DIR__) . '/app/init.php';

$app = new App();