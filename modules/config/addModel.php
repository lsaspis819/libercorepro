<?php
$name     = $_POST['name'] ?? '';
$endpoint = $_POST['endpoint'] ?? '';
$file     = __DIR__ . '/../../models/models.json';
$models   = json_decode(file_get_contents($file), true);

foreach ($models as $m) {
  if ($m['name'] === $name) {
    echo json_encode(['status'=>'error','message'=>'Modelo ya existe']);
    exit;
  }
}

$models[] = ['name'=>$name,'endpoint'=>$endpoint];
file_put_contents($file, json_encode($models, JSON_PRETTY_PRINT));
echo json_encode(['status'=>'success','models'=>$models]);
