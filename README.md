# Website Ann-Kathrin Seidel

**Testseite:** https://annisdl.github.io/website/
**Später:** https://www.ann-kathrin-seidel.de

Dieses Projekt enthält alle Texte und das Gerüst der Website. Bei jeder gespeicherten Änderung baut GitHub die Seite automatisch neu. Nach etwa zwei Minuten ist sie online.

Alle Design-Entscheidungen (Farben, Schriften, Aufbau, Regeln für Texte) stehen in **[DESIGN.md](DESIGN.md)**.

---

## So ändern Sie einen Text

1. Öffnen Sie den Ordner **`content`**.
2. Klicken Sie auf die Datei, die Sie ändern möchten (siehe Übersicht unten).
3. Klicken Sie oben rechts auf das **Stift-Symbol** („Edit this file“).
4. Ändern Sie den Text.
5. Klicken Sie oben rechts auf **„Commit changes …“**. Schreiben Sie im Fenster kurz hinein, was Sie geändert haben (z. B. „Kurstermine Frühjahr“), und bestätigen Sie mit **„Commit changes“**.
6. Nach etwa zwei Minuten ist die Änderung online. Den Fortschritt sehen Sie oben im Reiter **„Actions“**: Ein grüner Haken heißt „fertig“, ein rotes Kreuz heißt „Fehler“ (dann bleibt die alte Version online, es geht nichts kaputt).

## Welche Datei ist welche Seite?

Jede Seite gibt es zweimal: `.de.md` ist Deutsch, `.en.md` ist Englisch.

| Datei | Seite |
|---|---|
| `_index.de.md` / `_index.en.md` | Startseite (alle Abschnitte inkl. Fragen und Kontakt – Texte stehen oben im Kopf der Datei) |
| `beratung.de.md` / `.en.md` | Beratung (PRT) |
| `kurse.de.md` / `.en.md` | Kurse (MBPM) – **hier stehen die Kurstermine** (oben im Kopf der Datei, erscheinen auch auf der Startseite) |
| `downloads.de.md` / `.en.md` | Downloads (führt zu den beiden geschützten Bereichen) |
| `ueber-mich.de.md` / `.en.md` | Über mich |
| `impressum.de.md` / `.en.md` | Impressum |
| `datenschutz.de.md` / `.en.md` | Datenschutz |

## Die Schreibweise (Markdown) – das Wichtigste

| So schreiben Sie … | … so sieht es aus |
|---|---|
| `## Überschrift` | Zwischenüberschrift |
| `**fett**` | **fett** |
| `- Punkt` | Aufzählungspunkt |
| `[Linktext](/kurse)` | Link zu einer eigenen Seite (Dateiname ohne Endung) |
| `[Linktext](https://beispiel.de)` | Link zu einer fremden Seite |
| Leerzeile | neuer Absatz |
| `\` am Zeilenende | Zeilenumbruch ohne neuen Absatz |

Links zu eigenen Seiten schreiben Sie in **beiden Sprachen gleich**, z. B. `[Kurse](/kurse)`. Die Website führt automatisch zur Seite in der richtigen Sprache.

**Der Kopf jeder Datei** (zwischen den beiden `---`-Zeilen) enthält Titel, Menüeintrag und Adresse. Den Titel können Sie ändern, den Rest lassen Sie bitte, wie er ist.

## Bausteine im Text

| Baustein | Wirkung |
|---|---|
| `{{< buchen "beratung" >}}` | Knopf zur Buchung einer Beratung |
| `{{< buchen "kurs" >}}` | Knopf zur Kursbuchung |
| `{{< downloads "beratung" >}}` | Knopf zum Downloadbereich der Beratung |
| `{{< downloads "kurs" >}}` | Knopf zum Downloadbereich der Kurse |
| `{{< mail "Betreff" >}}` | E-Mail-Link mit vorausgefülltem Betreff |

Die Buchungslinks und die E-Mail-Adresse selbst stehen zentral in der Datei **`hugo.toml`** unter „IHRE ANGABEN“. Solange ein Buchungslink leer ist, erscheint statt des Knopfes ein Hinweis.

## Kurstermine aktualisieren (alle drei Monate)

In `kurse.de.md` (und `kurse.en.md`) stehen die Termine **oben im Kopf der Datei** unter `termine:`. Sie erscheinen automatisch auf der Kursseite und auf der Startseite.

```
termine:
  - titel: "MBPM-Kurs Winter 2027 · Hannover"
    datum: "27. Januar bis 17. März 2027"
    zeit: "mittwochs, 19:00–21:30 Uhr"
    ort: "Common Grounds Yoga, Hannover"
    umfang: "8 Abende à 2,5 Stunden"
    preis: "350 Euro"
```

- **Neuer Termin:** einen ganzen Block ab `- titel:` kopieren, direkt darunter einfügen und anpassen.
- **Vergangener Termin:** den ganzen Block löschen.
- Die Leerzeichen am Zeilenanfang müssen genau so bleiben – sonst meldet GitHub einen Fehler (rotes Kreuz) und die alte Version bleibt online.

## Downloadbereich (Meditationen und Materialien)

Die Dateien liegen **nur bei All-inkl.**, nie in diesem Projekt. Dort gibt es die Ordner `beratung` und `kurse`, im Ordner `kurse` die Unterordner `Woche 1` bis `Woche 7`, darin jeweils `Deutsche Meditationen` und `Englische Meditationen`.

- **Neue Datei:** bei All-inkl. in den passenden Ordner hochladen. Sie erscheint sofort in der Übersicht, der Dateiname wird zum Titel.
- **Datei entfernen:** bei All-inkl. aus dem Ordner löschen.
- **Passwort ändern:** in der All-inkl.-Verwaltung (KAS) beim Verzeichnisschutz.

Die Adressen der beiden Bereiche stehen in `hugo.toml` unter `[params.downloads]`. Die Vorlage der Übersichtsseiten liegt in `werkzeuge/downloadbereich/`.

## Fotos

Fotos liegen im Ordner `assets/bilder/`. Die Website verkleinert sie beim Bauen automatisch. Neues Foto: hochladen (Ordner öffnen → „Add file“ → „Upload files“), dann den Dateinamen im Kopf der passenden Textdatei bei `datei:` eintragen und bei `alt:` kurz beschreiben, was zu sehen ist.

## Eine frühere Fassung wiederherstellen

Jede Datei hat eine Versionsgeschichte: Datei öffnen → oben rechts **„History“**. Dort sehen Sie jede Änderung und können alte Texte herauskopieren.

## Was hier NIE hineingehört

- Passwörter und Zugangsdaten (die liegen in den „Secrets“ unter Settings)
- Kursmaterialien und PDFs für den Downloadbereich
- Daten von Klient/innen oder Kursteilnehmenden

Dieses Projekt ist während der Testphase **öffentlich einsehbar**.
