<?php

require_once HELPERS_DIR . 'DB.php';

function haeIlmoittautuminen($idhenkilo2, $idtapahtuma2) {
  return DB::run('SELECT * FROM ilmoittautuminen2 WHERE idhenkilo2 = ? AND idtapahtuma2 = ?',
                 [$idhenkilo2, $idtapahtuma2])->fetchAll();
}

function lisaaIlmoittautuminen($idhenkilo2, $idtapahtuma2) {
  DB::run('INSERT INTO ilmoittautuminen2 (idhenkilo2, idtapahtuma2) VALUES (?, ?)',
          [$idhenkilo2, $idtapahtuma2]);
  return DB::lastInsertId();
}

function poistaIlmoittautuminen($idhenkilo2, $idtapahtuma2) {
  return DB::run('DELETE FROM ilmoittautuminen2 WHERE idhenkilo2 = ? AND idtapahtuma2 = ?',
                 [$idhenkilo2, $idtapahtuma2])->rowCount();
}

?>