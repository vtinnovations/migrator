<?php

/*
 * Contao Migrator
 *
 * Package: vtinnovations/migrator
 * Copyright: V&T Innovations Team
 * Licence: LGPL-3.0-or-later
 * Website: https://www.v-t.one
 */

declare(strict_types=1);

/*
 * Deutsche UI-Texte für den Contao Migrator. Einzige Quelle: Backend-Modul, Lizenz-Panel,
 * Lizenz-Aktionen und das eigenständige Wiederherstellungs-Panel lesen alle von hier, damit kein
 * benutzersichtbarer Text in einer Klasse hartkodiert ist.
 */

$GLOBALS['TL_LANG']['tcmig']['sub']                     = 'Eine Contao&nbsp;5-Website auf einen neuen Host umziehen — als portables Paket herunterladen, ein Paket importieren oder direkt von Server zu Server übertragen.';
$GLOBALS['TL_LANG']['tcmig']['tab_export']              = 'Export';
$GLOBALS['TL_LANG']['tcmig']['tab_import']              = 'Import';
$GLOBALS['TL_LANG']['tcmig']['tab_s2s']                 = 'Server&#8209;zu&#8209;Server';
$GLOBALS['TL_LANG']['tcmig']['tab_recovery']            = 'Wiederherstellung';
$GLOBALS['TL_LANG']['tcmig']['license_locked']          = 'Dieses Plugin benötigt eine Lizenz. Aktiviere sie unter Contao → Einstellungen, um alle Funktionen freizuschalten.';
$GLOBALS['TL_LANG']['tcmig']['license_h']               = 'Lizenz erforderlich';
$GLOBALS['TL_LANG']['tcmig']['license_d']               = 'Der Migrator wird pro Domain über v-t.one lizenziert. Öffne Contao → Einstellungen und aktiviere dort deinen Lizenzschlüssel.';
$GLOBALS['TL_LANG']['tcmig']['license_key_label']       = 'Lizenzschlüssel';
$GLOBALS['TL_LANG']['tcmig']['license_btn']             = 'Einstellungen öffnen';
$GLOBALS['TL_LANG']['tcmig']['license_invalid']         = 'Dieser Lizenzschlüssel ist ungültig. Das Plugin bleibt gesperrt.';
$GLOBALS['TL_LANG']['tcmig']['recovery_h']              = 'Eigenständiges Wiederherstellungs-Panel';
$GLOBALS['TL_LANG']['tcmig']['recovery_d']              = 'Eine Datei im Web-Root, die eine Migration steuert und <code>contao:migrate</code> unabhängig vom Backend ausführt — nutze sie, falls das Backend nach einer versionsübergreifenden Wiederherstellung nicht mehr lädt.';
$GLOBALS['TL_LANG']['tcmig']['recovery_link']           = 'Eigenständiges Wiederherstellungs-Panel öffnen&nbsp;&rarr;';
$GLOBALS['TL_LANG']['tcmig']['recovery_note']           = ' Eine Datei im Web-Root, die eine Migration steuert und <code>contao:migrate</code> unabhängig vom Backend ausführt — nutze sie, falls das Backend nach einer versionsübergreifenden Wiederherstellung nicht mehr lädt.';
$GLOBALS['TL_LANG']['tcmig']['recovery_token']          = 'Wiederherstellungs-Token';
$GLOBALS['TL_LANG']['tcmig']['recovery_token_loc']      = '(auch in <code>var/migrator/auth.token</code>, nötig wenn das Backend nicht erreichbar ist)';
$GLOBALS['TL_LANG']['tcmig']['export_h']                = 'Export';
$GLOBALS['TL_LANG']['tcmig']['export_d']                = 'Ein portables <code>.tcmig</code>-Paket dieser Website erstellen und herunterladen.';
$GLOBALS['TL_LANG']['tcmig']['export_pass']             = 'Export-Passphrase';
$GLOBALS['TL_LANG']['tcmig']['export_pass_hint']        = '(optional — verschlüsselt Geheimnisse &amp; signiert das Paket)';
$GLOBALS['TL_LANG']['tcmig']['export_btn']              = 'Export starten';
$GLOBALS['TL_LANG']['tcmig']['import_h']                = 'Import';
$GLOBALS['TL_LANG']['tcmig']['import_d']                = 'Ein <code>.tcmig</code>-Paket hochladen und auf dieser Website wiederherstellen.';
$GLOBALS['TL_LANG']['tcmig']['import_file']             = 'Paketdatei';
$GLOBALS['TL_LANG']['tcmig']['import_file_hint']        = '(einzelne .tcmig)';
$GLOBALS['TL_LANG']['tcmig']['pass']                    = 'Passphrase';
$GLOBALS['TL_LANG']['tcmig']['pass_hint_signed']        = '(falls das Paket mit einer Passphrase signiert wurde)';
$GLOBALS['TL_LANG']['tcmig']['import_btn']              = 'Hochladen &amp; importieren';
$GLOBALS['TL_LANG']['tcmig']['split_q']                 = 'Paket zu groß für einen einzelnen Upload? Teile den Download unten in kleine Teile, wähle sie dann hier alle aus — sie werden nacheinander hochgeladen.';
$GLOBALS['TL_LANG']['tcmig']['split_size_label']        = 'Max. MB pro Teil';
$GLOBALS['TL_LANG']['tcmig']['split_prepare_btn']       = 'Teile vorbereiten';
$GLOBALS['TL_LANG']['tcmig']['split_parts_label']       = 'Alle Teile auf einmal wählen (.001, .002, …)';
$GLOBALS['TL_LANG']['tcmig']['split_upload_btn']        = 'Hochladen &amp; importieren';
$GLOBALS['TL_LANG']['tcmig']['js_no_files']             = 'Keine Dateien gewählt.';
$GLOBALS['TL_LANG']['tcmig']['js_uploading']            = 'Lade Teil';
$GLOBALS['TL_LANG']['tcmig']['js_upload_err']           = 'Fehler bei Teil';
$GLOBALS['TL_LANG']['tcmig']['js_upload_fail']          = 'Upload fehlgeschlagen (Netzwerk/Timeout) — neu laden und erneut versuchen.';
$GLOBALS['TL_LANG']['tcmig']['js_assembling']           = 'Füge Teile zusammen & starte Import…';
$GLOBALS['TL_LANG']['tcmig']['js_assemble_err']         = 'Assemble-Fehler:';
$GLOBALS['TL_LANG']['tcmig']['js_assemble_fail']        = 'Assemble fehlgeschlagen (Netzwerk/Timeout).';
$GLOBALS['TL_LANG']['tcmig']['js_fits_one']             = 'Paket passt in eine Datei — nutze Download oben.';
$GLOBALS['TL_LANG']['tcmig']['js_parts']                = 'Teile à ~';
$GLOBALS['TL_LANG']['tcmig']['js_total']                = 'gesamt';
$GLOBALS['TL_LANG']['tcmig']['js_part']                 = 'Teil';
$GLOBALS['TL_LANG']['tcmig']['js_dl_all']               = 'Alle nacheinander laden';
$GLOBALS['TL_LANG']['tcmig']['split_start_btn']         = 'Geteilten Import starten';
$GLOBALS['TL_LANG']['tcmig']['split_session']           = 'Geteilte Import-Sitzung %s — %d Teil(e) hochgeladen. Lade die Teile der Reihe nach hoch (.001, .002, …); als Nächstes wird Teil %s erwartet.';
$GLOBALS['TL_LANG']['tcmig']['next_part']               = 'Nächste Teildatei';
$GLOBALS['TL_LANG']['tcmig']['upload_part_btn']         = 'Teil %s hochladen';
$GLOBALS['TL_LANG']['tcmig']['assemble_btn']            = '%d Teil(e) zusammenfügen &amp; importieren';
$GLOBALS['TL_LANG']['tcmig']['s2s_intro']               = '<strong>Direkte Übertragung von Server zu Server</strong> — kein manuelles Herunterladen/Hochladen. Eine Installation ist das <strong>ZIEL</strong> (neuer Host, empfängt), die andere die <strong>QUELLE</strong> (alter Host, sendet). Der Migrator läuft auf BEIDEN.<ol style="margin:10px 0 4px;padding-left:22px;line-height:1.7"><li><strong>Am ZIEL</strong> (dieses Backend auf dem neuen Host) — Karte „Empfangen" unten: „Kopplungstoken erzeugen" klicken. Ein Einmal-Token, gültig nur für diese eine Übertragung und nur kurze Zeit.</li><li>Token <strong>kopieren</strong> und zur QUELLE bringen.</li><li><strong>An der QUELLE</strong> (Migrator-Backend des alten Hosts) — Karte „Senden": Basis-URL des Ziels und Token einfügen, eine Passphrase setzen, dann „Erstellen &amp; senden".</li><li>Die Quelle baut das Paket und pusht es HMAC-signiert direkt ans Ziel, das den Import automatisch startet.</li></ol><strong>Wichtig:</strong> Das Paket muss <strong>passphrase-signiert</strong> sein — dieselbe Passphrase brauchst du am Ziel zum Verifizieren. Notiere sie dir.';
$GLOBALS['TL_LANG']['tcmig']['recv_h']                  = 'Empfangen';
$GLOBALS['TL_LANG']['tcmig']['recv_mode']               = '(Modus B — ZIEL)';
$GLOBALS['TL_LANG']['tcmig']['recv_d']                  = 'Auf dem NEUEN Host: hier den Einmal-Token erzeugen und der Quelle geben.';
$GLOBALS['TL_LANG']['tcmig']['mint_btn']                = 'Kopplungstoken erzeugen';
$GLOBALS['TL_LANG']['tcmig']['send_h']                  = 'Senden';
$GLOBALS['TL_LANG']['tcmig']['send_mode']               = '(Modus B — QUELLE)';
$GLOBALS['TL_LANG']['tcmig']['send_d']                  = 'Auf dem ALTEN Host: Paket bauen und direkt an das gekoppelte Ziel senden.';
$GLOBALS['TL_LANG']['tcmig']['dest_url']                = 'Basis-URL des Ziels';
$GLOBALS['TL_LANG']['tcmig']['pairing']                 = 'Kopplungstoken';
$GLOBALS['TL_LANG']['tcmig']['send_pass_hint']          = '(erforderlich, damit das Ziel das Paket verifizieren kann)';
$GLOBALS['TL_LANG']['tcmig']['push_btn']                = 'Erstellen &amp; senden';
$GLOBALS['TL_LANG']['tcmig']['job']                     = 'Auftrag';
$GLOBALS['TL_LANG']['tcmig']['download_pkg']            = 'Paket herunterladen';
$GLOBALS['TL_LANG']['tcmig']['paused_pass_msg']         = 'Dieses Paket ist mit einer Passphrase signiert. Gib die Export-Passphrase ein, um es zu verifizieren und fortzufahren.';
$GLOBALS['TL_LANG']['tcmig']['paused_pass_btn']         = 'Verifizieren &amp; fortfahren';
$GLOBALS['TL_LANG']['tcmig']['compat_warn']             = 'Kompatibilitätswarnungen:';
$GLOBALS['TL_LANG']['tcmig']['compat_btn']              = 'Trotzdem fortfahren';
$GLOBALS['TL_LANG']['tcmig']['composer_warn']           = 'composer.json-Probleme, die die Installation am Ziel stören könnten — vor dem Versand prüfen:';
$GLOBALS['TL_LANG']['tcmig']['composer_btn']            = 'Trotzdem fortfahren';
$GLOBALS['TL_LANG']['tcmig']['composer_fix_btn']        = 'Fürs Migrations-Paket beheben (vendor/ mitschicken + portable composer.json)';
$GLOBALS['TL_LANG']['tcmig']['cw_missing']              = 'composer.json im Projekt-Root nicht gefunden — das Paket kann vor dem Versand nicht geprüft werden.';
$GLOBALS['TL_LANG']['tcmig']['cw_invalid_json']         = 'composer.json ist kein gültiges JSON — vor der Migration korrigieren.';
$GLOBALS['TL_LANG']['tcmig']['cw_repo_path']            = 'Repository „%s" ist ein lokales PATH-Repo (%s) — der Ziel-Host hat dieses Verzeichnis nicht, daher schlägt composer install fehl, sofern das Paket nicht veröffentlicht ist oder derselbe Pfad dort existiert.';
$GLOBALS['TL_LANG']['tcmig']['cw_repo_vcs']             = 'Repository „%s" ist ein %s-Repo (%s) — das Ziel braucht Netzwerkzugang und Zugangsdaten, um es beim composer install zu erreichen.';
$GLOBALS['TL_LANG']['tcmig']['cw_repo_custom']          = 'Eigenes composer-Repository „%s" (%s) — stelle sicher, dass es am Ziel-Host erreichbar und authentifiziert ist.';
$GLOBALS['TL_LANG']['tcmig']['cw_packagist_disabled']   = 'Packagist ist in der composer.json deaktiviert — alle Abhängigkeiten müssen aus den eigenen Repositories kommen, die am Ziel-Host erreichbar sein müssen.';
$GLOBALS['TL_LANG']['tcmig']['cw_dev_constraint']       = 'Paket „%s" ist mit einer dev-Version gefordert („%s") — dev-Versionen sind nicht reproduzierbar, sofern das Quell-Repo am Ziel nicht erreichbar ist.';
$GLOBALS['TL_LANG']['tcmig']['cw_min_stability']        = 'minimum-stability ist „%s" (nicht stable) — das Ziel könnte andere, instabile Versionen auflösen als die Quelle.';
$GLOBALS['TL_LANG']['tcmig']['cw_path_no_version']      = 'Path-Paket „%s" (%s) hat keine „version" in seiner composer.json — composer install könnte es am Ziel ablehnen (Path-Pakete sollten eine Version pinnen).';
$GLOBALS['TL_LANG']['tcmig']['urlmap_msg']              = 'Bestätige die Host-Umschreibung, bevor die Datenbank umgeschrieben wird:';
$GLOBALS['TL_LANG']['tcmig']['urlmap_old']              = 'Alter Host';
$GLOBALS['TL_LANG']['tcmig']['urlmap_new']              = 'Neuer Host';
$GLOBALS['TL_LANG']['tcmig']['urlmap_btn']              = 'Umschreibung anwenden';
$GLOBALS['TL_LANG']['tcmig']['jobs_h']                  = 'Aufträge';
$GLOBALS['TL_LANG']['tcmig']['no_jobs']                 = 'Noch keine Aufträge.';
$GLOBALS['TL_LANG']['tcmig']['col_id']                  = 'ID';
$GLOBALS['TL_LANG']['tcmig']['col_type']                = 'Typ';
$GLOBALS['TL_LANG']['tcmig']['col_state']               = 'Status';
$GLOBALS['TL_LANG']['tcmig']['col_progress']            = 'Fortschritt';
$GLOBALS['TL_LANG']['tcmig']['col_action']              = 'Aktion';
$GLOBALS['TL_LANG']['tcmig']['cancel_btn']              = 'Abbrechen';
$GLOBALS['TL_LANG']['tcmig']['cancel_confirm']          = 'Diesen Auftrag abbrechen?';
$GLOBALS['TL_LANG']['tcmig']['delete_btn']              = 'Löschen';
$GLOBALS['TL_LANG']['tcmig']['delete_confirm']          = 'Diesen Auftrag samt Paket/Backup löschen? Kann nicht rückgängig gemacht werden.';
$GLOBALS['TL_LANG']['tcmig']['dl']                      = 'herunterladen';
$GLOBALS['TL_LANG']['tcmig']['split_parts']             = 'Teile';
$GLOBALS['TL_LANG']['tcmig']['mint_text']               = 'Kopplungstoken (gültig bis %s UTC) — füge ihn in der QUELL-Installation ein. Er wird nur einmal angezeigt:';
$GLOBALS['TL_LANG']['tcmig']['err_no_package']          = 'Kein gültiges Paket hochgeladen.';
$GLOBALS['TL_LANG']['tcmig']['err_invalid_isess']       = 'Ungültige Import-Sitzung.';
$GLOBALS['TL_LANG']['tcmig']['err_no_part']             = 'Kein gültiger Teil hochgeladen.';
$GLOBALS['TL_LANG']['tcmig']['err_no_parts']            = 'Noch keine Teile hochgeladen.';
$GLOBALS['TL_LANG']['tcmig']['err_unknown_job']         = 'Unbekannter Auftrag %s.';
$GLOBALS['TL_LANG']['tcmig']['panel_key_label']           = 'Lizenzschlüssel';
$GLOBALS['TL_LANG']['tcmig']['panel_key_placeholder']     = 'XXXXX-XXXXX-XXXXX-XXXXX';
$GLOBALS['TL_LANG']['tcmig']['panel_activate']            = 'Lizenz prüfen & aktivieren';
$GLOBALS['TL_LANG']['tcmig']['panel_refresh']             = 'Lizenz aktualisieren';
$GLOBALS['TL_LANG']['tcmig']['panel_remove']              = 'Lizenz entfernen';
$GLOBALS['TL_LANG']['tcmig']['panel_remove_confirm']      = 'Lizenz entfernen und den Migrator auf dieser Instanz deaktivieren?';
$GLOBALS['TL_LANG']['tcmig']['panel_status_unlicensed']   = 'Nicht lizenziert';
$GLOBALS['TL_LANG']['tcmig']['panel_status_trial']        = 'Testlizenz aktiv';
$GLOBALS['TL_LANG']['tcmig']['panel_status_free']         = 'Free-Lizenz aktiv';
$GLOBALS['TL_LANG']['tcmig']['panel_status_pro']          = 'Pro-Lizenz aktiv';
$GLOBALS['TL_LANG']['tcmig']['panel_status_pro_fallback'] = 'Pro-Lizenz abgelaufen — Free-Funktionsumfang aktiv';
$GLOBALS['TL_LANG']['tcmig']['panel_status_expired']      = 'Lizenz abgelaufen';
$GLOBALS['TL_LANG']['tcmig']['panel_status_invalid']      = 'Lizenz kann auf dieser Installation nicht geprüft werden';
$GLOBALS['TL_LANG']['tcmig']['panel_key']                 = 'Schlüssel';
$GLOBALS['TL_LANG']['tcmig']['panel_package']             = 'Paket';
$GLOBALS['TL_LANG']['tcmig']['panel_pkg_free']            = 'Free';
$GLOBALS['TL_LANG']['tcmig']['panel_pkg_pro']             = 'Pro';
$GLOBALS['TL_LANG']['tcmig']['panel_pkg_demo']            = 'Demo';
$GLOBALS['TL_LANG']['tcmig']['panel_valid_from']          = 'Gültig ab';
$GLOBALS['TL_LANG']['tcmig']['panel_valid_until']         = 'Gültig bis';
$GLOBALS['TL_LANG']['tcmig']['panel_last_verified']       = 'Zuletzt geprüft';
$GLOBALS['TL_LANG']['tcmig']['panel_lifetime']            = 'unbefristet';
$GLOBALS['TL_LANG']['tcmig']['panel_configured_hosts']    = 'Konfigurierte Hosts';
$GLOBALS['TL_LANG']['tcmig']['panel_hint']                = 'Gib unten deinen V-T.ONE-Lizenzschlüssel ein und speichere, um den Migrator auf dieser Instanz freizuschalten.';
$GLOBALS['TL_LANG']['tcmig']['panel_unavailable']         = 'Lizenz-Panel nicht verfügbar.';
$GLOBALS['TL_LANG']['tcmig']['flash_activated']           = 'Lizenz aktiviert.';
$GLOBALS['TL_LANG']['tcmig']['flash_not_activated']       = 'Die Lizenz konnte für diese Instanz nicht aktiviert werden.';
$GLOBALS['TL_LANG']['tcmig']['flash_activate_failed']     = 'Die Lizenz konnte nicht aktiviert werden.';
$GLOBALS['TL_LANG']['tcmig']['flash_updated']             = 'Lizenz aktualisiert.';
$GLOBALS['TL_LANG']['tcmig']['flash_update_failed']       = 'Die Lizenz konnte nicht aktualisiert werden.';
$GLOBALS['TL_LANG']['tcmig']['flash_removed']             = 'Lizenz entfernt.';
$GLOBALS['TL_LANG']['tcmig']['flash_remove_failed']       = 'Die Lizenz konnte nicht entfernt werden.';
$GLOBALS['TL_LANG']['tcmig']['err_no_domain']           = 'Keine Domain auf dieser Instanz konfiguriert — trage zuerst die Domain der Startseite ein.';
$GLOBALS['TL_LANG']['tcmig']['err_empty_key']           = 'Gib einen Lizenzschlüssel ein.';
$GLOBALS['TL_LANG']['tcmig']['err_no_state']            = 'Es ist keine Lizenz zum Aktualisieren gespeichert.';
$GLOBALS['TL_LANG']['tcmig']['err_generic']             = 'Die Lizenzanfrage konnte nicht abgeschlossen werden.';

/*
 * Funktionsstufen. Export, Import und das Wiederherstellungs-Panel sind der Free-Funktionsumfang;
 * die direkte Server-zu-Server-Übertragung ist die kostenpflichtige Fähigkeit. Diese Texte
 * benennen diese Grenze überall, wo ein Operator ihr begegnet: im Statusblock der Einstellungen,
 * im gesperrten Server-zu-Server-Reiter, in der Ablehnung eines selbst gebauten POST und im
 * Wiederherstellungs-Panel.
 */
$GLOBALS['TL_LANG']['tcmig']['panel_capabilities']      = 'Enthalten';
$GLOBALS['TL_LANG']['tcmig']['cap_archive']             = 'Export, Import & Wiederherstellung';
$GLOBALS['TL_LANG']['tcmig']['cap_direct']              = 'Server-zu-Server-Übertragung';
$GLOBALS['TL_LANG']['tcmig']['tier_locked']             = 'Die Server-zu-Server-Übertragung ist in dieser Lizenz nicht enthalten. Export, Import und Wiederherstellung bleiben verfügbar.';
$GLOBALS['TL_LANG']['tcmig']['s2s_tier_h']              = 'In dieser Lizenz nicht enthalten';
$GLOBALS['TL_LANG']['tcmig']['s2s_tier_d']              = 'Die direkte Server-zu-Server-Übertragung erfordert eine Pro-Lizenz. Exportiere stattdessen ein .tcmig-Paket und importiere es auf dem Ziel — dieser Weg ist in jeder Lizenz enthalten. Für eine direkte Übertragung benötigen sowohl die sendende als auch die empfangende Installation die Pro-Fähigkeit.';
$GLOBALS['TL_LANG']['tcmig']['rec_tier']                = 'Diese Lizenz umfasst Export, Import und Wiederherstellung. „Pairing-Token erzeugen“ erfordert eine Pro-Lizenz und bleibt deaktiviert.';

$GLOBALS['TL_LANG']['tcmig']['rec_title']               = 'Contao Migrator — Wiederherstellung';
$GLOBALS['TL_LANG']['tcmig']['rec_login_h']             = 'Contao Migrator — Wiederherstellung';
$GLOBALS['TL_LANG']['tcmig']['rec_token_label']         = 'Operator-Token';
$GLOBALS['TL_LANG']['tcmig']['rec_open']                = 'Wiederherstellungs-Panel öffnen';
$GLOBALS['TL_LANG']['tcmig']['rec_no_token']            = 'Es existiert noch kein Operator-Token. Starte einmal einen Export oder Import im Backend, damit die Token-Datei erstellt wird, und komm dann hierher zurück.';
$GLOBALS['TL_LANG']['tcmig']['rec_wrong_token']         = 'Falscher Token.';
$GLOBALS['TL_LANG']['tcmig']['rec_locked']              = 'Dieses Plugin ist gesperrt. Aktiviere unter Contao → Einstellungen in der Legende „V-T.ONE Licence management“, Abschnitt „Migrator“, eine gültige Lizenz, um die Wiederherstellungs-Aktionen freizuschalten. Der Status bleibt lesbar, aber alle Aktionen sind deaktiviert.';
$GLOBALS['TL_LANG']['tcmig']['rec_drive']               = 'Aktiven Auftrag antreiben';
$GLOBALS['TL_LANG']['tcmig']['rec_migrate']             = 'contao:migrate ausführen';
$GLOBALS['TL_LANG']['tcmig']['rec_mint']                = 'Kopplungstoken erzeugen';
$GLOBALS['TL_LANG']['tcmig']['rec_cancel']              = 'Auftrag abbrechen';

$GLOBALS['TL_LANG']['tcmig']['rec_login_title']         = 'Migrator Wiederherstellung — Login';
$GLOBALS['TL_LANG']['tcmig']['rec_panel_title']         = 'Migrator Wiederherstellung';
$GLOBALS['TL_LANG']['tcmig']['rec_panel_h']             = 'Contao Migrator — Wiederherstellungs-Panel';
$GLOBALS['TL_LANG']['tcmig']['rec_loading']             = 'Lädt…';
$GLOBALS['TL_LANG']['tcmig']['rec_no_job']              = 'Kein Migrations-Auftrag gefunden.';
$GLOBALS['TL_LANG']['tcmig']['rec_no_active_job']       = 'Kein aktiver Auftrag.';
$GLOBALS['TL_LANG']['tcmig']['rec_no_active_drive']     = 'Kein aktiver Auftrag zum Antreiben.';
$GLOBALS['TL_LANG']['tcmig']['rec_restart_failed']      = 'Auftrag konnte nicht neu gestartet werden.';
$GLOBALS['TL_LANG']['tcmig']['rec_need_pass']           = ' — Passphrase nötig';
$GLOBALS['TL_LANG']['tcmig']['rec_pass_signed']         = 'Dieses Paket ist passphrase-signiert.';
$GLOBALS['TL_LANG']['tcmig']['rec_pass_prompt']         = 'Gib die Export-Passphrase ein, um zu verifizieren und fortzufahren:';
$GLOBALS['TL_LANG']['tcmig']['rec_pass_placeholder']    = 'Export-Passphrase';
$GLOBALS['TL_LANG']['tcmig']['rec_pass_submit']         = 'Verifizieren & fortfahren';
$GLOBALS['TL_LANG']['tcmig']['rec_verifying']           = 'Verifiziere…';
$GLOBALS['TL_LANG']['tcmig']['rec_pass_error']          = 'Passphrase-Fehler: %s';
$GLOBALS['TL_LANG']['tcmig']['rec_pass_req_failed']     = 'Passphrase-Anfrage fehlgeschlagen.';
$GLOBALS['TL_LANG']['tcmig']['rec_driving']             = 'Treibe an…';
$GLOBALS['TL_LANG']['tcmig']['rec_tick_error']          = 'Tick-Fehler: %s';
$GLOBALS['TL_LANG']['tcmig']['rec_migrating']           = 'Migriere…';
$GLOBALS['TL_LANG']['tcmig']['rec_migrate_running']     = 'Führe contao:migrate aus…';
$GLOBALS['TL_LANG']['tcmig']['rec_migrate_nojson']      = 'Migrate fehlgeschlagen — HTTP %s (kein JSON). Siehe Log.';
$GLOBALS['TL_LANG']['tcmig']['rec_empty_response']      = '(leere Antwort — vermutlich PHP-Timeout oder Speicherlimit)';
$GLOBALS['TL_LANG']['tcmig']['rec_migrate_error']       = 'Migrate-Fehler: %s';
$GLOBALS['TL_LANG']['tcmig']['rec_migrate_done']        = 'contao:migrate fertig (Exit %s). Backend neu laden.';
$GLOBALS['TL_LANG']['tcmig']['rec_migrate_failed']      = 'contao:migrate fehlgeschlagen (migrate Exit %s, assets Exit %s).';
$GLOBALS['TL_LANG']['tcmig']['rec_migrate_req_failed']  = 'Migrate-Anfrage fehlgeschlagen (Netzwerk/Abbruch): %s';
$GLOBALS['TL_LANG']['tcmig']['rec_unknown']             = 'unbekannt';
$GLOBALS['TL_LANG']['tcmig']['rec_minting']             = 'Erzeuge…';
$GLOBALS['TL_LANG']['tcmig']['rec_mint_error']          = 'Erzeugungs-Fehler: %s';
$GLOBALS['TL_LANG']['tcmig']['rec_mint_head']           = 'Kopplungstoken (Einmal-Nutzung, gültig bis %s):';
$GLOBALS['TL_LANG']['tcmig']['rec_mint_note']           = 'Füge ihn in das Push-Formular der QUELL-Installation ein. Wird nur einmal angezeigt — jetzt kopieren.';
$GLOBALS['TL_LANG']['tcmig']['rec_mint_req_failed']     = 'Erzeugungs-Anfrage fehlgeschlagen.';
$GLOBALS['TL_LANG']['tcmig']['rec_cw_head']             = 'composer.json-Warnungen vor Versand:';
$GLOBALS['TL_LANG']['tcmig']['rec_cw_fix']              = 'Fürs Paket beheben';
$GLOBALS['TL_LANG']['tcmig']['rec_cw_continue']         = 'Trotzdem fortfahren';
$GLOBALS['TL_LANG']['tcmig']['rec_confirm_error']       = 'Bestätigungs-Fehler: %s';
$GLOBALS['TL_LANG']['tcmig']['rec_confirm_req_failed']  = 'Bestätigungs-Anfrage fehlgeschlagen.';
$GLOBALS['TL_LANG']['tcmig']['rec_fix_error']           = 'Fix-Fehler: %s';
$GLOBALS['TL_LANG']['tcmig']['rec_fix_req_failed']      = 'Fix-Anfrage fehlgeschlagen.';
$GLOBALS['TL_LANG']['tcmig']['rec_cancel_confirm']      = 'Diesen Auftrag abbrechen?';
$GLOBALS['TL_LANG']['tcmig']['rec_cancel_error']        = 'Abbrechen-Fehler: %s';
$GLOBALS['TL_LANG']['tcmig']['rec_cancel_req_failed']   = 'Abbrechen-Anfrage fehlgeschlagen.';
$GLOBALS['TL_LANG']['tcmig']['rec_hint']                = '„Antreiben“ bringt eine pausierte/laufende Migration voran. „contao:migrate ausführen“ repariert das Datenbank-Schema (erstellt Tabellen, die ein neueres Contao nach einer versionsübergreifenden Wiederherstellung erwartet) UND veröffentlicht die Bundle-Web-Assets neu (erstellt public/bundles/ neu — behebt ein ungestyltes Backend/Frontend nach frischer Wiederherstellung). „Kopplungstoken erzeugen“ erstellt einen Einmal-Token für Modus B (diese Installation ist das ZIEL) — füge ihn in der Quell-Installation ein. Alles läuft server-seitig in-process — keine Shell nötig.';
