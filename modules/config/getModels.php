<?php
$file = __DIR__ . '/../../models/models.json';
if (!file_exists($file)) file_put_contents($file, json_encode([]));
header('Content-Type: application/json');
echo file_get_contents($file);
