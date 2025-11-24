<?php

require_once HELPERS_DIR . 'DB.php';

function lisaaHenkilo($nimi, $email, $salasana) {
    DB::run('INSERT INTO henkilo2 (nimi, email, salasana) VALUES (?, ?, ?);', [$nimi, $email, $salasana]);
    return DB::lastInsertId();
}

function haeHenkiloSahkopostilla($email) {
    return DB::run('SELECT * FROM henkilo2 WHERE email = ?;', [$email])->fetchAll();
}

  function haeHenkilo($email) {
    return DB::run('SELECT * FROM henkilo2 WHERE email = ?;', [$email])->fetch();
  }

?>