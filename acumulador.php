<?php

$archivo = __DIR__ . '/contador.dat';


$fp = fopen($archivo, 'c+');                 
if ($fp === false) {
  echo '<p>Error: no se pudo abrir contador.dat</p>';
  return;
}
if (!flock($fp, LOCK_EX)) {                  
  fclose($fp);
  echo '<p>Error: no se pudo bloquear contador.dat</p>';
  return;
}


rewind($fp);
$contenido = stream_get_contents($fp);
$cont = (int)trim((string)$contenido);
$cont++;


rewind($fp);
ftruncate($fp, 0);
fwrite($fp, (string)$cont);
fflush($fp);
flock($fp, LOCK_UN);
fclose($fp);

// Mostrar
echo "<p style='font-family:Arial; font-size:1.1rem'>Cantidad de visitas: <b>{$cont}</b></p>";
