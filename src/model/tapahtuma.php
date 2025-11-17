<?php

  require_once HELPERS_DIR . 'DB.php';

  function haeTapahtumat() {
    return DB::run('SELECT * FROM tapahtuma2 ORDER BY tap_alkaa;')->fetchAll();
  }

    function haeTapahtuma($id) {
    return DB::run('SELECT * FROM tapahtuma2 WHERE idtapahtuma2 = ?;',[$id])->fetch();
  }

?>
