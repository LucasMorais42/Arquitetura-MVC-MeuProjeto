<?php
//Processa todos os uploads das fotos que enviarmos
require_once '../app/Controllers/UploadController.php';
$uploadController = new UploadController();
$uploadController -> upload();