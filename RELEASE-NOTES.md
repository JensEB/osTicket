# Release Notes osTicket FREE (deutsche Version)

Neueste Version oben. Die Release Notes des offiziellen osTicket stehen in `WHATSNEW.md` (englisch).

---

## v1.18.5 Patch 0 (Dezember 2026)

**Sicherheitsupdate, bitte umgehend installieren.**

Basis ist das offizielle osTicket v1.18.5 vom 2. Dezember 2026. Es enthält über 100 Sicherheitskorrekturen,
darunter Lücken, die ohne Anmeldung ausnutzbar sind. Einige wurden öffentlich bekannt, bevor es einen Fix gab.
Die Patch-Nummer beginnt mit dieser upstream-Version wieder bei 0.

### Was behoben wurde (Überblick)

- **PDF-Export:** Präparierte Ticketinhalte konnten beim Erzeugen eines PDFs Schadcode auf dem Server ausführen
  oder Dateien nachladen.
- **API:** Über API-Aufrufe ließen sich Dateien vom Server lesen oder fremde Anhänge an Tickets hängen.
- **E-Mail-Eingang:** Antworten per E-Mail konnten im Namen anderer Personen (auch von Agenten) gebucht werden.
  Gesperrte Absender konnten weiter auf Tickets antworten. Anhänge und verschachtelte Mails werden strenger geprüft.
- **Anmeldung und Konten:** Kontoübernahme über die Registrierung, Session-Fixation, fehlender Abmelde-Zwang nach
  Passwort- und 2FA-Änderungen, Login-Sperre umgehbar.
- **Anhänge:** Download-Links waren nicht an den Anhang und die Zugriffsrechte gebunden; interne Anhänge waren
  unter Umständen ohne Anmeldung abrufbar.
- **Datenbank:** SQL-Injection in Suche und Export (nur für angemeldete Agenten).
- **Rechte im Agentenbereich:** zahlreiche Stellen, an denen Agenten Daten anderer Abteilungen sehen oder
  ändern konnten (Tasks, Queues, Textbausteine, Benutzer, Organisationen, Ticket-Zusammenführung).
- **Cross-Site-Scripting:** an vielen Stellen im Agenten- und Kundenbereich.

Zusätzlich in der deutschen Version korrigiert:

- Cross-Site-Scripting im Tab „Dateianhänge“, in der Anrufanzeige (TAPI), im Rücklink der Task-Ansicht und in den
  hervorgehobenen Wissensdatenbank-Artikeln auf der Startseite des Kundenportals.
- Inline-Anzeige von PDF-Anhängen nur noch für echte PDFs (`application/pdf`).
- Antworten von Agenten per E-Mail werden nur noch als Agentenbeitrag gebucht, wenn der Agent aktiv ist und
  Zugriff auf das Ticket hat.
- Der Update-Check prüft das Zertifikat des Update-Servers.
- Die Ticket-Schnellzusammenführung funktioniert mit den neuen Prüfungen von osTicket 1.18.5.
- Ticket-Zugangslinks führten in eine Endlosschleife, wenn für das Kundenkonto eine Passwortänderung ausstand
  (z. B. nach einem nicht abgeschlossenen Passwort-Reset). Die Passwortänderung wird jetzt erst bei der Anmeldung
  mit dem Konto verlangt.
- Agenten und Kunden konnten sich nach einer automatischen Abmeldung wegen Inaktivität im selben Browser nicht
  wieder anmelden (zurück zur Anmeldeseite). Für Agenten übernommen aus osTicket (Pull Request #7037), für Kunden
  entsprechend ergänzt.
- Links zur Registrierungsbestätigung und zum Zurücksetzen des Passworts liefen je nach Zeitzone des
  Datenbankservers falsch ab: westlich von UTC sofort, in Deutschland erst 1 bis 2 Stunden nach der eingestellten
  Gültigkeit. Die Gültigkeit wird jetzt unabhängig von der Zeitzone korrekt geprüft (Korrektur eines Fehlers aus
  osTicket, bis er dort behoben ist).
- Systemprotokoll (Admin-Panel → Dashboard → Systemprotokolle): Der Datumsfilter schließt jetzt den gewählten End-Tag
  ein, und Datumsangaben im Format TT.MM.JJ werden auch ohne Datumswähler richtig erkannt.
- Schnellsuche der Agenten: Suchbegriffe mit Leerzeichen und Zahlen (z. B. Adressen mit Postleitzahl) lösen keine
  zusätzliche, bei großen Datenbanken sehr aufwendige Ticketnummernsuche mehr aus. Übernommen aus osTicket (Pull
  Request #7029).
- E-Mail-Versand: Anhänge, die Plugins als Datenstring übergeben, können jetzt auch als Inline-Bild eingebettet werden.
- Cross-Site-Scripting: Namen von Organisationen, Formular- und Aufgabentitel im PDF sowie Kategorien, Themen und
  Fragen der Wissensdatenbank im Kundenportal werden escaped.
- Datumsfelder: Ein nicht lesbares Datum (z. B. Formular ohne JavaScript abgeschickt) führt zu einer Fehlermeldung
  statt zu einem Abbruch der Seite.

### Was sich für Nutzer ändert

**Kunden**
- **Bisher versendete Ticket-Links (`view.php?auth=…`) sind nach dem Update ungültig.** Neue Links gelten 7 Tage.
  Kunden können sich jederzeit mit E-Mail-Adresse und Ticketnummer anmelden.
- **Download-Links für Anhänge gelten 24 Stunden.**
- Bei der Registrierung wird das Passwort erst nach Bestätigung der E-Mail-Adresse vergeben.
- Eine Änderung der E-Mail-Adresse im Profil muss über einen Link an die neue Adresse bestätigt werden.
- Nach einer Passwortänderung werden andere angemeldete Sitzungen beendet.
- Anhänge werden strenger geprüft (Dateityp, Größe, Inline-Bilder). Ist im Formular kein Anhang erlaubt, werden
  Anhänge verworfen.
- Im Kundenportal erscheinen nur aktive, öffentliche Themen.

**Agenten**
- Nach Passwort- oder 2FA-Änderungen werden alle anderen Sitzungen des Kontos beendet.
- Nach mehreren Fehlversuchen greift die Login-Sperre jetzt browserübergreifend.
- Viele Ansichten zeigen nur noch Daten aus Abteilungen, auf die der Agent Zugriff hat.
- „Ticket zusammenführen“ mit „Kind-Ticket löschen“ erfordert das Recht zum Löschen.
- CSV-Exporte: Zellen, die mit `=`, `+`, `-` oder `@` beginnen, werden als Text exportiert.

### Hinweise für Administratoren

1. **Keine Datenbankänderung.** Das Update besteht nur aus dem Austausch der Dateien; der Upgrader muss nicht laufen.

2. **Browser-Cache:** Die Dateiversion für CSS und JavaScript wurde erhöht. Falls der Editor (Inline-Bilder)
   trotzdem Fehler zeigt: Browser-Cache leeren.

3. **Reverse-Proxy / Load-Balancer (vor dem Update prüfen!):** Betrifft nur Installationen, bei denen ein
   vorgeschalteter Proxy oder Load-Balancer die HTTPS-Verbindung annimmt und intern per HTTP an den Webserver
   weitergibt. Läuft das Zertifikat direkt auf dem Webserver, ist nichts zu tun.

   HTTPS wird hinter einem Proxy nur noch erkannt, wenn dessen IP-Adresse in `include/ost-config.php` unter
   `TRUSTED_PROXIES` **ausdrücklich** eingetragen ist. Der Platzhalter `*` reicht dafür nicht mehr.
   ```php
   define('TRUSTED_PROXIES', '10.0.0.5,10.0.1.0/24');   // Beispiel: IPs/Netze des Proxys, durch Komma getrennt
   ```
   Der Proxy muss einen vom Browser mitgeschickten `X-Forwarded-Proto`-Header überschreiben.

   **Kein `*` verwenden:** Für HTTPS wird `*` ignoriert, für die Client-IP aber weiterhin als „jedem vertrauen“
   ausgewertet. Dann kann jeder Besucher über einen `X-Forwarded-For`-Header eine beliebige IP-Adresse vortäuschen
   (falsche IPs in Protokollen und Tickets, Umgehung der IP-bezogenen Login-Sperre). Bitte immer die konkreten
   Adressen oder Netze des Proxys eintragen. Ohne Proxy bleibt `TRUSTED_PROXIES` leer.

   **Symptome ohne diesen Eintrag:**
   - Ist „HTTPS erzwingen“ aktiv: Die Seite lädt nicht („zu viele Weiterleitungen“), und Anmeldung bzw.
     Formulare enden mit „400 HTTPS Protocol Required“.
   - Ist „HTTPS erzwingen“ nicht aktiv: osTicket läuft, setzt das Sitzungs-Cookie aber ohne `Secure`-Kennzeichen.
     Außerdem wird die echte Client-IP nicht erkannt (Protokolle, Login-Sperre).

   Alternativ kann der Webserver selbst `HTTPS=on` setzen, wenn er ausschließlich über den Proxy erreichbar ist
   (z. B. nginx/PHP-FPM: `fastcgi_param HTTPS on;`).

4. **Helpdesk-URL prüfen:** Unter *Admin-Panel → Einstellungen → System → Helpdesk-URL* muss die richtige
   Adresse stehen. Passwort-Reset- und Ticket-Links werden daraus gebaut.

5. **Sehr alte Installationen (ursprünglich osTicket 1.6 oder älter):** Anhänge, die noch aus 1.6 im alten
   Upload-Ordner liegen und nie migriert wurden, sind über die Weboberfläche nicht mehr abrufbar. Das betrifft
   nur Systeme, die einmal mit 1.6 begonnen haben, auch wenn sie später bis 1.18.4 aktualisiert wurden.
   Prüfen (Tabellenpräfix ggf. anpassen):
   ```sql
   SELECT COUNT(*) FROM ost_file WHERE bk = '6';
   ```
   Ergebnis `0`: nichts zu tun. Sonst die Dateien vor dem Update in die Datenbank übernehmen:
   ```
   php manage.php file migrate --backend 6 --to D
   ```

6. **E-Mail-Absender:** osTicket erkennt Agenten bei E-Mail-Antworten an der Absenderadresse. Am Mailserver
   sollten E-Mails mit gefälschtem Absender der eigenen Domain abgewiesen werden (SPF/DMARC).

7. **E-Mail-Abruf per Pipe (`api/pipe.php`):** Antworten von Absendern auf der Sperrliste werden jetzt ebenfalls
   abgewiesen (bisher nur neue Tickets). Bei Pipe-Zustellung meldet osTicket eine abgewiesene Mail – wie schon
   bisher bei gesperrten neuen Tickets oder nicht lesbaren Mails – mit einem Exit-Code ungleich 0 und einem Eintrag
   wie `PHP Fatal error: Uncaught TicketDenied: Email from banned address denied` im PHP-Fehlerlog. Diese Einträge
   sind erwartet und kein Fehler des Updates. Der Mailserver weist die Mail dann ab bzw. sendet sie zurück.
   Der Abruf per IMAP/POP3 (Cron) ist davon nicht betroffen.

8. **Update-Check:** Der Server benötigt ein aktuelles CA-Zertifikatsbündel für PHP/curl. Ist keines
   eingerichtet (z. B. ältere Windows/XAMPP-Installationen ohne `curl.cainfo`), meldet der Update-Check
   „Up to date“, ohne den Update-Server zu erreichen.

9. **Plugins** sind in diesem Release unverändert. Aktualisierte Plugins folgen bei Bedarf mit Patch 1.
