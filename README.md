# GrenzwertTimer für IP-Symcon

Ein IP-Symcon-Modul mit den vier Bool-Statusvariablen **Aktiv**, **Anzeige**, **Fertig** und **Läuft**.

## Konfiguration
- Messwert-Variable: numerische Integer- oder Float-Variable
- Grenzwert
- Timer-Dauer (s)
- Nachlauf Anzeige (s)

## Verhalten
- Messwert oberhalb Grenzwert: `Läuft=true`, `Anzeige=true`, `Fertig=false`; beide Timer werden abgebrochen.
- Messwert unterhalb Grenzwert: Fertig-Countdown startet einmalig.
- Nach Timer-Dauer: `Fertig=true`, `Läuft=false`; danach beginnt die Nachlauf Anzeige.
- Nach Nachlauf Anzeige: `Anzeige=false`.
- Messwert exakt auf Grenzwert: keine Zustandsänderung.
- `Aktiv=false`: Timer stoppen und `Anzeige`, `Fertig`, `Läuft` auf `false` setzen.

Steigt der Messwert während des Countdowns wieder über den Grenzwert, wird der Countdown abgebrochen. Ein neuer Countdown beginnt beim nächsten Unterschreiten.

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
