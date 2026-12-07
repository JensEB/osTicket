# Release Notes osTicket FREE (deutsche Version)

Neueste Version oben. Die Release Notes des offiziellen osTicket stehen in `WHATSNEW.md` (englisch).

---

## v1.18.5 Patch 2 (in Vorbereitung)

Korrekturen zu Patch 1. Keine Datenbankänderung, nur Dateien austauschen.

### Was behoben wurde

- **Übergeordnete Hilfethemen sperren** (*Admin-Panel → Einstellungen → Tickets*): Die Einstellung sperrte jedes
  Hilfethema mit Unterthemen, auch wenn keines der Unterthemen angezeigt wurde (z. B. deaktiviert, nur intern oder
  für die Abteilung des Agenten nicht freigegeben). Das Thema war dann sichtbar, ließ sich aber nicht auswählen.
  Gesperrt wird ein Hilfethema jetzt nur noch, wenn in der Auswahl mindestens eines seiner Unterthemen erscheint.
  Der Hilfetext der Einstellung wurde ergänzt.
- **Zeiterfassung 2.0.6:** Der Dialog „Bearbeitungszeit ändern“ und die Seite „Zeittypen“ lehnen Eingaben ab, die
  als Liste statt als Text übermittelt werden. Bisher wurde in diesem Fall als Grund bzw. Zeittyp „Array“
  gespeichert. Betraf nur berechtigte Agenten bzw. Admins (Ergebnis der Sicherheitsprüfung des Plugins).
- **Deutsche Übersetzung:** einheitliche Sie-Form („Die Suche läuft noch. Bitte warten Sie.“) und klarere
  Formulierung beim Ändern der E-Mail-Adresse („Eine neue Anforderung ersetzt die bisherige.“).

### Hinweise für Administratoren

1. **Keine Datenbankänderung.** Das Update besteht nur aus dem Austausch der Dateien; der Upgrader muss nicht laufen.
2. **Übergeordnete Hilfethemen:** Bei eingeschalteter Einstellung „Übergeordnete Hilfethemen sperren“ können Themen,
   deren Unterthemen alle ausgeblendet sind, wieder ausgewählt werden.
3. **Plugins:** Zeiterfassung (`time_recording.phar`) auf 2.0.6 aktualisiert. Die übrigen Plugins sind unverändert.

### Commits in diesem Release

Alle neuen Commits gegenüber osTicket FREE v1.18.5 Patch 1, in zeitlicher Reihenfolge. Nicht aufgeführt sind
Commits, die nur Zweige zusammenführen oder nur Release Notes bzw. README ändern.

#### osTicket FREE – 3 Commits

- `0fae737e` FREE: Update plugin time\_recording to v2.0.6
- `140df961` FREE: Deutsche Übersetzung - Formulierungen und Texte der Plus-Anpassungen
- `ab11fd54` FREE: Übergeordnete Hilfethemen nur sperren, wenn ein Unterthema sichtbar ist

---

## v1.18.5 Patch 1 (Dezember 2026)

Korrekturen zu Patch 0. Keine Datenbankänderung, nur Dateien austauschen.

### Was behoben wurde

- **Hilfethemen ohne übergeordnetes Thema:** Fehlte das übergeordnete Thema eines Hilfethemas (z. B. direkt in der
  Datenbank gelöscht), brachen das Agenten-Dashboard und andere Seiten mit einem Fatal Error ab. Das verwaiste
  Unterthema wird jetzt ausgeblendet. Übernommen aus osTicket (Pull Request #7038).
- **Auswahlbaum der Hilfethemen:** Namen mit Anführungszeichen oder Backslash ließen das Auswahlfeld leer bleiben;
  HTML in Namen wurde ausgeführt. Namen werden jetzt korrekt maskiert, das Feld zeigt den Pfad als Klartext. In
  übersetzten Auswahltexten (z. B. „— Hilfethema auswählen —“) steht kein `\` mehr vor Apostrophen. Im
  Kundenformular „Neues Ticket“ werden die Namen der Hilfethemen ebenfalls maskiert.
- **Fehlermails „Duplicate entry … for key 'file_object'“:** Eingebettete Bilder, die bereits einem anderen Objekt
  mit derselben ID zugeordnet sind, erzeugten beim Speichern einen Datenbankfehler mit Fehlermail. Das betraf schon
  die Standarddaten (Logo in der E-Mail-Vorlage und auf der Seite „Zwei-Faktor-Authentifizierung“). Die Bilder
  bleiben wie bisher erhalten; der Fehler tritt nicht mehr auf.
- **Zeiterfassung 2.0.5:** Lief der Cron während der Migration nach einem Update, griff die tägliche Bereinigung auf
  die noch nicht angelegte Tabelle `…timesheet_log` zu (Datenbankfehler mit Fehlermail). Die Bereinigung wartet
  jetzt, bis die Migration abgeschlossen ist.
- **Kundenportal:** „Zurücksetzen“ hebt die Markierung des Absenden-Knopfs wieder auf.
- **Deutsche Übersetzung** der neuen Texte aus osTicket 1.18.5 (u. a. E-Mail-Adresse ändern, Registrierung,
  Fehlermeldungen).
- Thread-Suche: Die Anzahl der Treffer aus der Anfrage wird wie bei allen anderen Suchen auf 25 begrenzt
  (vorsorglich).

### Hinweise für Administratoren

1. **Keine Datenbankänderung.** Das Update besteht nur aus dem Austausch der Dateien; der Upgrader muss nicht laufen.
2. **Browser-Cache:** Geändert wurden `js/jstree_element.js`, `js/osticket.js` und die deutschen JavaScript-Texte.
   Bis der Browser die neuen Dateien lädt, gilt das alte Verhalten; bei Bedarf Seite neu laden (Strg+F5).
3. **Fehlermails nach Patch 0:** Meldungen „Duplicate entry '…' for key 'file_object'“ und
   „Table '…timesheet_log' doesn't exist“ waren unbedenklich; es gingen keine Daten verloren.
4. **Eigene Themes für den Kundenbereich:** Die mit 1.18.5 neue Seite „E-Mail-Adresse ändern“ gibt ihr HTML jetzt
   über `include/client/email-change.inc.php` aus und kann wie die übrigen Kundenseiten im Theme ersetzt werden.
5. **Plugins:** Zeiterfassung (`time_recording.phar`) auf 2.0.5 aktualisiert. Die übrigen Plugins sind unverändert.

### Commits in diesem Release

Alle neuen Commits gegenüber osTicket FREE v1.18.5 Patch 0, in zeitlicher Reihenfolge. Nicht aufgeführt sind
Commits, die nur Zweige zusammenführen oder nur Release Notes bzw. README ändern.

#### osTicket FREE – 9 Commits

- `b12c5b0a` FREE: Hilfethemen mit fehlendem übergeordneten Thema ohne Fatal Error (upstream PR #7038)
- `1a27d892` FREE: E-Mail-Adresse ändern - Ausgabe in Template verschoben (email-change.inc.php)
- `bf3e54ac` FREE: Hilfethemen-Namen im Auswahlbaum (jsTree) und im Kundenformular maskiert
- `d42ad464` FREE: Deutsche Übersetzung für die neuen Texte aus osTicket 1.18.5
- `1355c2ab` FREE: Kundenportal - "Zurücksetzen" entfernt die Markierung des Absenden-Knopfs
- `8b64299b` FREE: Thread-Suche - limit aus der Anfrage begrenzt
- `2c497c83` FREE: Anhänge - kein fehlschlagendes INSERT bei gleicher Objekt-ID anderer Typen
- `f4a7db6e` FREE: Update plugin time\_recording to v2.0.5
- `472d1f8f` FREE: set patch 1 flag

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

### Commits in diesem Release

Alle neuen Commits gegenüber osTicket FREE v1.18.4 Patch 6, in zeitlicher Reihenfolge. Nicht aufgeführt sind
Commits, die nur Zweige zusammenführen oder nur Release Notes bzw. README ändern.

#### osTicket (upstream) v1.18.5 – 158 Commits

- `4ccd4bdd` issue: Export Agents Without Permissions
- `a0cfc2fb` issue: Empty Ticket Replies On Windows
- `c1247907` fix(thread): Preserve attachments when editing entries
- `2820f8ea` fix(ticket): Handle pending reopen time in SLA calculation
- `8f912a42` fix(drafts): Restore guest drafts on reopen
- `6a0986f0` fix(users): Preserve existing logins on bulk confirmation resend
- `57eee632` perf(attachments): Look up the requested file reference directly
- `94ef8208` pages: Preserve translated titles on body-only edits
- `daf7a42a` fix(format): Handle objects without a string representation in htmlchars
- `6c45e4c9` perf(queues): Count queue badges in one aggregate row
- `f2c72098` security: Collaborator Name XSS
- `199e9367` security: Thread Event Name XSS
- `83c774ca` security: PDF Object Deserialization
- `60de47d9` security: API Attachment Storage Keys
- `dc006282` security: API Attachment Input Boundary
- `bc1d33ee` security: Registration Import Context
- `436b44f1` security: PDF CSS Resource Guard
- `613eaa7b` security: Web Ticket Field Restrictions
- `beef795e` security: Draft Namespace Boundary
- `85fd774c` security: Ticket Merge Authorization
- `2f15ef06` security: Ticket User Edit Authorization
- `13320359` security: Closed Task Access
- `cb6fb03d` security: Ticket ZIP Task Access
- `93119fcc` security: Field Configuration Authorization
- `8193772b` security: Form Answer Deletion Authorization
- `a396add1` security: Classic User Delete Authorization
- `ade535b2` security: enforce classic user action permissions
- `7df19bc6` security: List Item Administration
- `e52c71c6` security: restrict shared queue mutations
- `bad032e0` security: Classic Organization Authorization
- `dd4fced3` security: Canned Image Visibility
- `040bbb1e` security: Sequence Name XSS
- `97283a22` security: Public Attachment Visibility
- `28df421c` security: Restrict anonymous page attachment access to public content
- `89c9564a` security: Staff Password Reset Policy
- `0af18025` security: Installer Prefix Validation
- `41fa03af` security: Legacy File Backend Web Access
- `fde5430b` security: Collaborator Edit Authorization
- `b817d076` security: Task Reply Authorization
- `08ee9ac1` security: Task Status Authorization
- `43668d30` security: Client Inline Image Visibility
- `a804cb68` security: User Selection Data Scope
- `a880a184` security: Sequence Management Authorization
- `dbb163e9` security: Schedule Management Authorization
- `5926f041` security: Task Preview Access
- `d59fe789` security: Queue Preview Visibility
- `0b4c504d` security: keep legacy personal searches private in previews
- `272cee6e` security: Help Topic Session Context
- `8a1f098f` security: Translation Phrase XSS
- `da8ea7d7` security: Installer State and Config Escaping
- `bfdad7f5` security: Client Confirmation Token Expiration
- `0c430c3a` security: restrict shared queue export preference writes
- `11f9b042` security: guard source task in task creation flow
- `dcba8434` Show active departments when creating tasks
- `83e5d294` Restrict task creation form to task creators
- `ff0eb1af` Reject inactive task destinations on submission
- `59060b42` issue: Inline Image Upload CSRF
- `079ced0e` issue: Template Inline Images
- `b2b62cf8` issue: Allow Iframe Fullscreen
- `0483c3ef` Do not grant fullscreen for unrelated iframe allow values
- `035e96fd` Limit linked task metadata to authorized viewers
- `7f789a9a` Recheck task visibility for saved exports
- `9102ae15` Keep assigned tasks visible across departments and status
- `5183c80f` Keep linked task summaries on tickets only
- `188217a9` Bind scalar ORM intersect inputs
- `79d9a0f7` Bind ORM range values and preserve trusted report expressions
- `593bd475` Reject malformed staff password reset identifiers
- `73be0468` security: restrict help-topic file previews to authorized session files
- `9beda31f` security: enforce department scope on canned response writes
- `eb9d6c1f` Enforce user permissions during CSV imports
- `1232b0c3` Keep protected ticket forms on update
- `18045ec7` Restrict form answer deletion to editable stale data
- `0c415969` Preserve hidden form attachments during edits
- `22a0e5ed` Block canned replies from ticket API input
- `6df82264` Reject existing file IDs from ticket API input
- `8579b7d2` Scope client inline files to visible ticket and draft
- `b1a57878` Reject unrelated inline file keys in email messages
- `523222dc` Deduplicate repeated inline images in outbound mail
- `39521d75` Bound TNEF property counts and stream reads
- `3217df0a` Bound recursive MIME decoding depth and parts
- `ecbfff23` Treat parameterized SVG as active content
- `bf38308b` Restrict client help topics to active public options
- `5228043d` Bound anonymous client upload volume per session and IP
- `0713348f` Surface anonymous upload limits in fallback and widget
- `9a45eb42` Reject request-supplied staff thread attachments
- `934a4f4b` Scope agent image picker to visible content
- `be2aad58` Keep attachment names inside ticket ZIP folders
- `c1a0359f` Remove draft attachment references during cleanup
- `50ac0d62` Enforce attachment policy on inbound email
- `12460270` Reject spoofed email attachment MIME types
- `7fa544d8` Bound image thumbnail decoding and scaling
- `1a81bef1` Validate inline data URI images against attachment policy
- `95ca9b80` Enforce client attachment field policy at submission
- `37af84d6` Batch stored-file checks before attachment selection
- `3de24575` Deny inline CIDs when client reply attachments are disabled
- `5fa61955` Require current parent access for private file downloads
- `be9bd8af` Match profile attachment access to directory permissions
- `e1ac9e03` Isolate form attachments by saved answer file IDs
- `95234ee3` Align draft attachment cleanup with namespace selection
- `11174f6d` Bind signed email replies to current sender access
- `cc4c5160` Neutralize spreadsheet formulas in CSV exports
- `38bec93c` Version outbound Message-ID signatures with legacy decoding
- `8e5f63f4` Persist login throttles across sessions
- `8eea5ebd` Use cryptographic randomness for numeric codes
- `bf18601e` Block active style elements in stored ticket content
- `0fe651fd` Check ticket department for manager release
- `2dc92aa9` Recheck reset token expiry before password change
- `eb8becb3` Drop untrusted box shadows before PDF rendering
- `b6dc8837` Scope canned response reads to picker visibility
- `6ea2dbb1` Trust forwarded HTTPS only from configured proxy peers
- `10f7ef54` Bound public avatar dimensions before GD scaling
- `9a40a2f5` Require explicit helpdesk URL during installation
- `fa6860b0` Require admin access for translation AJAX records
- `1ef751cd` Escape request host in alternate client links
- `f72ece40` Require directory access for organization selection AJAX
- `27189dba` Require profile edit permission for quick note writes
- `55263b89` Require edit permission for profile form dialogs
- `9d771a83` Enforce attachment type and size limits for staff uploads
- `c05ab634` Restrict filter action configuration form to admins
- `0db5a6af` Reject banlisted senders before email thread matching
- `306175bb` Use supported API error arguments for banned mail
- `9f270772` Return success for visual ticket links
- `a3c73d0c` fix(search): bound staff lookup queries
- `0f6c06f4` perf(search): serialize staff autocomplete requests
- `6c62449c` fix(search): prevent duplicate ticket search requests
- `951fc3dc` Make legacy test runner compatible with PHP event and Node
- `b2a07f56` Preserve Event model alias when PHP has no native Event
- `5b1ba44c` fix(auth): Defer persistent throttling from 1.17.x
- `6df362d5` fix(auth): Persist login strikes in the config table
- `2673dd75` fix(sessions): Accept six-bit PHP session IDs
- `f3347469` security: Email Address Output Encoding
- `55075be1` issue: PDF Avatar Display Cleanup
- `3d41b617` security: Gravatar HTTPS Transport
- `db7b7245` security: expire ticket access links after seven days
- `e2662302` security: require mailbox confirmation before registration password
- `ada67987` security: revoke sessions after password and 2FA changes
- `7ecb8d6c` security: confirm client email before changing address
- `d8d72a76` fix(auth): rotate session and CSRF state at login
- `5d8e16dc` fix(thread): preserve safe draft inline images
- `6fe44816` fix(draft): submit draft ID with inline images
- `4ba75300` fix(draft): read ID from image upload result
- `3f24102f` fix(draft): keep inline upload and reply on the same draft
- `f8dce501` fix(mail): preserve Outlook inline images after CID validation
- `1c31a428` fix(attachments): Bound shared file permission checks
- `1656565b` fix(attachments): Bind downloads to the selected attachment
- `f95833a9` fix(attachments): Expire download links 24 hours after issuance
- `baa0d1a7` Allow passive collaborators to reply by email
- `c4c09109` fix(queues): Respect agent visibility in fallback counts
- `acba068c` fix(email): Use ticket field policy for inbound attachments
- `364eb147` fix(format): Preserve inline image references regardless of attribute order
- `603be1ed` fix(drafts): Share the first draft across overlapping editor uploads
- `4e3b3979` fix(images): Resolve content IDs only in inline image sources
- `3b5d0eb5` fix(editors): Sign inline images with their saved content reference
- `c61dfdd8` fix(auth): Use the ticket participant role when signing access links
- `a53a45df` fix(tests): Recognize variable writes and ORM minimum aggregates
- `7750b2a0` security: Collaborator Preview Name XSS
- `7375eccf` security: Enforce Client Password Change Restriction
- `2e98c7d5` fix(mail): Convert template bodies to text before building MIME parts

#### osTicket FREE – 21 Commits

- `134e98e3` FREE: Ticket-Schnellzusammenführung an 1.18.5 angepasst
- `96b64452` FREE: XSS in eigenen Anpassungen behoben (Review 1.18.5)
- `44cdbe01` FREE: Inline-Anzeige von PDFs auf exakt application/pdf beschränkt (XSS)
- `230126f1` FREE: E-Mail-Antwort als Agent nur mit Ticketzugriff hochstufen
- `de8b6f4c` FREE: reset patch flag to 0 (neue upstream-Version 1.18.5)
- `537d0f99` FREE: THIS\_VERSION auf v1.18.5
- `bafcb5b0` FREE: GIT\_VERSION auf v1.18.5 (c0cb19a) - Cache-Busting für geänderte JS/CSS
- `73e9f39d` FREE: Update-Check mit TLS-Prüfung und Formatprüfung der Antwort
- `420677cc` FREE: Endmarke der Anpassung 'fix empty mail bodies from htmLawed' korrigiert
- `59a57b28` FREE: Mailer H1/H2 korrigiert
- `65e10c16` FREE: H4 Ausgabe der Wissensdatenbank auf der Startseite escaped
- `51ba8c01` FREE: H3 auskommentierte Body-Ausgabe im Tab Dateianhänge entfernt
- `28b456dd` FREE: Keine erzwungene Passwortänderung für Gast-Sitzungen (Zugangslink)
- `7f0716c1` FREE: Paketordner \_FREE\_osTicket\_p\* in .gitignore
- `84d812ec` FREE: Agenten-Login nach Leerlauf-Timeout (upstream PR #7037); TIME\_BOMB-Kommentar
- `160d9aa6` FREE: Schnellsuche ohne Ticketnummer-Suche bei Begriffen mit Leerzeichen (upstream PR #7029)
- `b9062acf` FREE: Kunden-Login nach Leerlauf-Timeout (analog upstream PR #7037)
- `b027d790` FREE: Ablauf von Reset-/Bestätigungstoken zeitzonenunabhängig (Misc::db2gmtime)
- `020092f9` FREE: Systemprotokoll-Datumsfilter: End-Tag inklusive, deutsches Datumsformat
- `bde4a4a8` FREE: Namen und Titel in Agenten- und Kunden-Templates escaped (upstream-Code)
- `d1020a72` FREE: Datumsfeld - unlesbares Datum ohne Fatal Error (DatetimePickerWidget, Misc::user2gmtime)
