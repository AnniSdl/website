<?php
// Erzeugt die Übersicht eines Downloadbereichs automatisch aus den Ordnern.
// Neue Dateien erscheinen, sobald sie hochgeladen sind.

// Adresse der Website (beim Umzug auf die endgültige Adresse hier ändern)
const WEBSITE = 'https://annisdl.github.io/website/';

// Nur diese Dateiarten werden angezeigt
const DATEIARTEN = ['mp3', 'm4a', 'wav', 'aac', 'ogg', 'mp4', 'm4v', 'mov', 'pdf', 'epub', 'docx', 'pptx', 'jpg', 'jpeg', 'png', 'zip'];

function text(string $s): string {
    // Mac-Umlaute (zerlegt gespeichert) für die Anzeige zusammensetzen
    if (class_exists('Normalizer')) { $s = Normalizer::normalize($s) ?: $s; }
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function groesse(int $bytes): string {
    return $bytes >= 1048576
        ? number_format($bytes / 1048576, 1, ',', '.') . ' MB'
        : max(1, (int) round($bytes / 1024)) . ' KB';
}

function lies_ordner(string $pfad): array {
    $ordner = $dateien = [];
    foreach (scandir($pfad) ?: [] as $name) {
        if ($name[0] === '.' || is_link("$pfad/$name")) { continue; }
        if (is_dir("$pfad/$name")) { $ordner[] = $name; }
        elseif (in_array(strtolower(pathinfo($name, PATHINFO_EXTENSION)), DATEIARTEN, true)) { $dateien[] = $name; }
    }
    natcasesort($ordner);
    natcasesort($dateien);
    return [$ordner, $dateien];
}

function zeige_dateien(string $pfad, string $url, array $dateien): void {
    echo '<ul class="dateien">';
    foreach ($dateien as $name) {
        $art = strtoupper(pathinfo($name, PATHINFO_EXTENSION));
        echo '<li><a href="', text($url . rawurlencode($name)), '" download>',
            text(str_replace('_', ' ', pathinfo($name, PATHINFO_FILENAME))), '</a> <span class="leise">',
            text($art), ', ', groesse((int) filesize("$pfad/$name")), '</span></li>';
    }
    echo '</ul>';
}

function zeige_ordner(string $pfad, string $url, int $ebene): void {
    [$ordner, $dateien] = lies_ordner($pfad);
    if ($dateien) { zeige_dateien($pfad, $url, $dateien); }
    if (!$ordner && !$dateien) { echo '<p class="leise">Hier gibt es noch keine Dateien.</p>'; }
    foreach ($ordner as $name) {
        $weiter = [$pfad . '/' . $name, $url . rawurlencode($name) . '/', $ebene + 1];
        if ($ebene === 1) {
            echo '<details><summary>', text($name), '</summary><div class="antwort">';
            zeige_ordner(...$weiter);
            echo '</div></details>';
        } else {
            $h = 'h' . min($ebene, 6);
            echo "<$h>", text($name), "</$h>";
            zeige_ordner(...$weiter);
        }
    }
}

function zeige_uebersicht(string $titel, string $einleitung, string $pfad): void {
    header('Content-Type: text/html; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: private, no-cache');
    header("Content-Security-Policy: default-src 'none'; style-src 'self'; font-src 'self'; base-uri 'none'; form-action 'none'");
    ?><!doctype html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= text($titel) ?> · Ann-Kathrin Seidel</title>
  <link rel="stylesheet" href="../gestaltung/css/main.css">
</head>
<body>
  <a class="skip" href="#inhalt">Zum Inhalt springen</a>
  <header class="site-header">
    <div class="wrap header-inner">
      <a class="site-title" href="<?= text(WEBSITE) ?>">
        <svg viewBox="0 0 40 40" aria-hidden="true" focusable="false"><path d="M6 26C2 12 18 2 28 9s4 22-9 19S8 13 22 11" fill="none" stroke="#183f3b" stroke-width="1.6"/><circle cx="22" cy="11" r="2.6" fill="#c9957c"/></svg>
        <span>Ann-Kathrin Seidel</span>
      </a>
      <div class="kopf-rechts"><a href="<?= text(WEBSITE) ?>">Zurück zur Website</a></div>
    </div>
  </header>
  <main id="inhalt">
    <header class="wrap seitenkopf"><h1><?= text($titel) ?></h1></header>
    <div class="wrap content">
      <p><?= text($einleitung) ?></p>
      <div class="faq"><?php zeige_ordner($pfad, '', 1); ?></div>
    </div>
  </main>
</body>
</html>
<?php
}
