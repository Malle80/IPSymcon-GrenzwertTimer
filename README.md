# GrenzwertTimer für IP-Symcon

Ein IP-Symcon-Modul mit den vier Bool-Statusvariablen **Aktiv**, **Anzeige**, **Fertig** und **Läuft**.

## Konfiguration
- Messwert-Variable: numerische Integer- oder Float-Variable
- Grenzwert Läuft
- Grenzwert Fertig
- Timer-Dauer (s)
- Nachlauf Anzeige (s)

## Verhalten
- Messwert oberhalb **Grenzwert Läuft**: `Läuft=true`, `Anzeige=true`, `Fertig=false`; beide Timer werden abgebrochen.
- Nachdem `Läuft=true` war, startet der Fertig-Countdown, sobald der Messwert unter **Grenzwert Fertig** fällt. Vor dem Überschreiten von Grenzwert Läuft startet kein Countdown.
- Nach Timer-Dauer: `Fertig=true`, `Läuft=false`; danach beginnt die Nachlauf Anzeige.
- Nach Nachlauf Anzeige: `Anzeige=false`.
- Messwert exakt auf Grenzwert: keine Zustandsänderung.
- `Aktiv=false`: Timer stoppen und `Anzeige`, `Fertig`, `Läuft` auf `false` setzen.

Steigt der Messwert während des Countdowns wieder über **Grenzwert Läuft**, wird der Countdown abgebrochen. Ein neuer Countdown beginnt erst, wenn Grenzwert Läuft erneut überschritten und anschließend Grenzwert Fertig unterschritten wird.

## Installation über Module Control
Repository-URL:
`https://github.com/Malle80/IPSymcon-GrenzwertTimer`

In IP-Symcon unter **Kerninstanzen → Module** die Repository-URL als Modul-Repository hinzufügen/aktualisieren. Danach die Instanz **Grenzwert Timer** hinzufügen und konfigurieren.

## Dateien
- `library.json`: Repository-Metadaten
- `GrenzwertTimer/module.json`: Modul-Metadaten
- `GrenzwertTimer/module.php`: Modulimplementierung
- `GrenzwertTimer/form.json`: Konfigurationsformular

## Hinweis
Vor produktivem Einsatz in der konkreten IP-Symcon-Version testen. Die Modulstruktur folgt dem üblichen IP-Symcon-Library-Aufbau.
