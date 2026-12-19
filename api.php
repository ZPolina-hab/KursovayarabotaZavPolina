<?php
require 'config.php';
header('Content-Type: application/json; charset=utf-8');
echo json_encode(getSiteData($pdo), JSON_UNESCAPED_UNICODE);