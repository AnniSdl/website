<?php
// Wer nur die Hauptadresse aufruft, landet auf der Downloads-Seite der Website.
require __DIR__ . '/gestaltung/uebersicht.php';
header('Location: ' . WEBSITE . 'downloads/', true, 302);
