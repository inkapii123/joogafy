<?php $this->layout('template', ['title' => $tapahtuma['nimi']]) ?>

<?php
  $start = new DateTime($tapahtuma['tap_alkaa']);
  $end = new DateTime($tapahtuma['tap_loppuu']);
?>

<h1><?=$tapahtuma['nimi']?></h1>
<div><?=$tapahtuma['kuvaus']?></div>
<div>Alkaa: <?=$start->format('j.n.Y G:i')?></div>
<div>Loppuu: <?=$end->format('j.n.Y G:i')?></div>

if ($loggeduser) {
  if (!$ilmoittautuminen) {
    echo "<div class='flexarea'><a href='ilmoittaudu?id={$tapahtuma['idtapahtuma2']}' class='button'>ILMOITTAUDU</a></div>";
  } else {
    echo "<div class='flexarea'>";
    echo "<div>Olet ilmoittautunut tapahtumaan!</div>";
    echo "<a href='peru?id={$tapahtuma['idtapahtuma2']}' class='button'>PERU ILMOITTAUTUMINEN</a>";
    echo "</div>";
  }
}