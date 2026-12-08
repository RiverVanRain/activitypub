<?php

/**
 * ActivityPub
 * @author Nikolai Shcherbin
 * @license GNU Affero General Public License version 3
 * @copyright (c) Nikolai Shcherbin 2022
 * @link https://wzm.me
 **/

return [
    // WEBFINGER
    'activitypub:webfinger:resource:empty' => 'Ungültige Ressource',
    'activitypub:webfinger:resource:no_match' => "Angeforderter Host - %s stimmt nicht mit dem tatsächlichen Host - %s überein",
    'activitypub:webfinger:resource:no_user' => 'Zugriff für das angeforderte Konto verweigert',

    // GENERAL
    'admin:activitypub' => 'ActivityPub',
    'settings:activitypub' => 'ActivityPub',

    'admin:activitypub:settings' => 'Basis-Konfiguration',
    'settings:activitypub:settings' => 'Basis-Konfiguration',

    'settings:activitypub:permissions' => 'Berechtigungen',
    'settings:activitypub:permissions:enable_activitypub' => 'Benutzern erlauben, ActivityPub für ihr Konto zu aktivieren',
    'settings:activitypub:permissions:enable_group' => 'ActivityPub für Gruppen aktivieren',
    'settings:activitypub:permissions:resolve_remote' => 'Benutzern erlauben, entfernte Aktivitäten und Akteure aufzulösen',
    'settings:activitypub:permissions:resolve_remote:help' => 'Wenn nicht aktiviert, ist die entfernte Suche im Suchformular nicht möglich.',
    'admin:activitypub:types' => 'Typen',
    'settings:activitypub:types:core' => 'Kern-Typen',
    'settings:activitypub:types:dynamic' => 'Dynamische Typen',
    'settings:activitypub:types:select' => '- Auswählen -',

    'activitypub:object:aptype' => 'ActivityPub-Objekt: %s',

    'settings:activitypub:types:dynamic:subtype' => 'Elgg-Objekt',
    'settings:activitypub:types:dynamic:aptype' => 'ActivityPub-Objekt',

    'admin:activitypub:activities' => 'Aktivitäten',
    'activitypub:activities:guid' => 'GUID',
    'activitypub:activities:created' => 'Erstellt',
    'activitypub:activities:collection' => 'Sammlung',
    'activitypub:activities:activity_type' => 'Typ',
    'activitypub:activities:actor' => 'Akteur',
    'activitypub:activities:activity_object' => 'Objekt',
    'activitypub:activities:queued' => 'In Warteschlange',
    'activitypub:activities:processed' => 'Verarbeitet',
    'activitypub:activities:status' => 'Status',
    'activitypub:activities:actions' => 'Aktionen',

    'activitypub:activities:published' => 'Veröffentlicht',
    'activitypub:activities:unpublished' => 'Nicht veröffentlicht',
    'activitypub:activities:none' => 'Keine ActivityPub-Aktivitäten gefunden',
    'activitypub:activities:friendlytime' => 'd/m/Y - H:i',

    'settings:activitypub:global' => 'Domänen steuern',
    'settings:activitypub:global:help' => 'Whitelisted Domains haben Priorität: 
	<div>- wenn beide Felder ausgefüllt sind, wird die Whitelist bevorzugt, aber geblockte werden ignoriert;</div>
- wenn nur die Whitelist ausgefüllt ist, werden nur Domains aus dieser Liste global erlaubt.',
    'settings:activitypub:global:whitelisted_domains' => 'Global whitelisted Domains',
    'settings:activitypub:global:whitelisted_domains:help' => 'Domains erlauben, Anfragen an Ihre App zu senden. Geben Sie Domains zeilenweise ein.',
    'settings:activitypub:global:blocked_domains' => 'Global geblockte Domains',
    'settings:activitypub:global:blocked_domains:help' => 'Domains blockieren, Anfragen an Ihre App zu senden. Geben Sie Domains zeilenweise ein.',

    'settings:activitypub:content' => 'Inhalt',
    'settings:activitypub:content:remote_user_searchable' => 'Entfernte Benutzer durchsuchbar',
    'settings:activitypub:content:remote_user_searchable:help' => 'Wenn aktiviert, können lokale Benutzer entfernte Benutzer in der Elgg-App durchsuchen.',
    'settings:activitypub:content:remote_group_searchable' => 'Entfernte Gruppen durchsuchbar',
    'settings:activitypub:content:remote_group_searchable:help' => 'Wenn aktiviert, können lokale Benutzer entfernte Gruppen in der Elgg-App durchsuchen.',
    'settings:activitypub:content:remote_object_searchable' => 'Entfernte Objekte durchsuchbar',
    'settings:activitypub:content:remote_object_searchable:help' => 'Wenn aktiviert, können lokale Benutzer entfernte Objekte in der Elgg-App durchsuchen.',
    'settings:activitypub:content:objects_slugs' => 'Objekt-URL-Slugs hinzufügen',
    'settings:activitypub:content:objects_slugs:help' => 'Für Aktivitäten prüfen wir das Vorhandensein von Subtyp-Namen in den Links. In der Regel entspricht dieser Name dem Subtyp, zum Beispiel in "domain.com/blog/view/123/title-of-the-post/", bedeutet "blog" den Subtyp "blog". Manchmal können Links jedoch andere Namen haben, zum Beispiel in "domain.com/stories/view/123/title-of-the-post/" sind "stories" nicht gleichwertig zum Subtyp "story". Geben Sie in diesen Fällen solche URL-Slugs hier an. Trennen Sie Wörter mit Kommas.',

    'settings:activitypub:outbox' => 'Postausgang',
    'settings:activitypub:outbox:process_outbox_handler' => 'Aktivitäten senden',
    'settings:activitypub:outbox:process_outbox_handler:help' => 'Aktivitäten im Postausgang werden nicht sofort gesendet, sondern vorbereitet und in einer Warteschlange gespeichert.',
    'settings:activitypub:outbox:remove_outbox_activities' => 'Nicht veröffentlichte Aktivitäten entfernen',
    'settings:activitypub:outbox:remove_outbox_activities:help' => 'Entfernt in die Warteschlange gestellte, nicht verarbeitete und nicht veröffentlichte Aktivitäten im Postausgang nach einem Tag, wenn etwas mit ihnen nicht stimmt. Deaktiviert lassen, um sie alle zu behalten.',

    'settings:activitypub:inbox' => 'Posteingang',
    'settings:activitypub:inbox:process_inbox_handler' => 'Eingehendes verarbeiten',
    'settings:activitypub:inbox:process_inbox_handler:help' => 'Aktivitäten im Posteingang, die verarbeitet werden müssen (z. B. Create, mit oder ohne Antwort), werden nicht sofort verarbeitet, sondern in einer Warteschlange gespeichert.',
    'settings:activitypub:inbox:remove_inbox_activities' => 'Nicht veröffentlichte Aktivitäten entfernen',
    'settings:activitypub:inbox:remove_inbox_activities:help' => 'Entfernt in die Warteschlange gestellte, nicht verarbeitete und nicht veröffentlichte Aktivitäten im Posteingang nach einem Tag, wenn etwas mit ihnen nicht stimmt. Deaktiviert lassen, um sie alle zu behalten.',
    'settings:activitypub:inbox:import_inbox' => 'Intervall zum Importieren von Posteingängen',
    'settings:activitypub:inbox:import_inbox:help' => "<div>Wenn Ihr Posteingang keine Aktivität von einem entfernten Benutzer erhält, können Sie ihn zwangsweise importieren. Legen Sie das Intervall fest, in dem der Cron die Postausgänge aller entfernten Benutzer prüft, die Ihre lokalen Benutzer folgen. Standardmäßig ist der Import deaktiviert.</div>
Hinweis: Dies kann die Last auf Ihrem Server erhöhen.",

    'settings:activitypub:server' => 'Server',
    'settings:activitypub:server:instance' => 'Instanzparameter',
    'settings:activitypub:server:instance:host' => 'Host',
    'settings:activitypub:server:instance:host:help' => 'Der Standard-Hostname ist localhost. Wenn Sie aus einem Netzwerk erreichbar sein möchten, können Sie einen benutzerdefinierten Hostnamen übergeben.',
    'settings:activitypub:server:instance:port' => 'Port',
    'settings:activitypub:server:instance:port:help' => 'Der Standardport ist 443. Wenn Sie ihn anpassen möchten, können Sie einen Port-Parameter übergeben.',
    'settings:activitypub:server:instance:types' => 'Typen',
    'settings:activitypub:server:instance:types:help' => "Diese Option teilt der Instanz mit, welches Verhalten anzuwenden ist, wenn eine unbekannte Eigenschaft oder ein undefinierter Typ auftritt. 
<div>Standardmäßig ist eine Instanz im 'strengen' Modus konfiguriert.</div>
<div>Wenn ein nicht-standardmäßiger Typ auftritt, der nicht als Dialekt definiert ist, wird eine Ausnahme ausgelöst.</div>
<div>Dies kann blockierend sein, wenn Sie mit vielen Arten von Föderationen arbeiten.</div>
<div>Sie können Ihre Instanz daher mit einer weniger strengen Anforderung auf zwei Weisen konfigurieren:</div>
<div>- ignore : nicht-standardmäßige Typen und Eigenschaften werden ignoriert</div>
- include: nicht-standardmäßige Typen und Eigenschaften werden festgelegt und auf der Fly erstellt.
",
    'settings:activitypub:server:instance:types:strict' => 'streng',
    'settings:activitypub:server:instance:types:ignore' => 'ignorieren',
    'settings:activitypub:server:instance:types:include' => 'einbeziehen',
    'settings:activitypub:server:http' => 'HTTP-Parameter',
    'settings:activitypub:server:http:timeout' => 'Timeout (in Sekunden)',
    'settings:activitypub:server:http:timeout:help' => 'Der Standard-Timeout für HTTP-Anfragen beträgt 10 Sekunden.',
    'settings:activitypub:server:http:retries' => 'Wiederholungen',
    'settings:activitypub:server:http:sleep' => 'Pause (in Sekunden)',
    'settings:activitypub:server:http:sleep:help' => "Andere föderierte Server könnten Probleme haben und HTTP-Fehler (5xx) zurückgeben.
<div>Die Server-Instanz kann versuchen, eine andere Instanz zu erreichen. </div>
<div>Standardmäßig werden 2 weitere Versuche ('Wiederholungen') mit 5 Sekunden Abstand ('Pause') vor einem Fehlschlag unternommen.</div>
Einstellung auf 0 würde niemals eine erneute Übertragung der Nachricht versuchen.",
    'settings:activitypub:server:cache' => 'Cache-Parameter',
    'settings:activitypub:server:cache:enable' => 'Cache aktivieren',
    'settings:activitypub:server:cache:enable:help' => "Der Standard-Cachetyp ist 'Dateisystem'. Der Cache ist standardmäßig aktiviert.
<div>Sie können das Caching von Objekten mit dem Parameter 'enabled' deaktivieren.</div>",
    'settings:activitypub:server:cache:ttl' => 'TTL (in Sekunden)',
    'settings:activitypub:server:cache:ttl:help' => "Die Time To Live (TTL) eines Elements ist die Zeit in Sekunden zwischen dem Speichern des Elements und dem Zeitpunkt, zu dem es als veraltet gilt.
<div>Der Standardwert ist 3600.</div>",

    'settings:activitypub:development' => 'Entwicklung',
	'settings:activitypub:development:help' => 'Protokolle werden gespeichert in '. elgg_get_data_path() . 'activitypub/logs/',
    'settings:activitypub:development:server_logger' => 'Serverprotokoll-Ausgabe',
    'settings:activitypub:development:server_logger:help' => 'Standardmäßig ist der Treiber Monolog\\Logger. Manchmal, zu Testzwecken, kann es sinnvoll sein, die Protokollausgabe zu aktivieren.',
    'settings:activitypub:development:log_general_inbox_error' => 'Allgemeine Anfragefehler protokollieren',
    'settings:activitypub:development:log_general_inbox_error:help' => 'Protokolliert den Fehler, wenn etwas komplett schiefgeht im Posteingang, Interaktionsanfragen.',
    'settings:activitypub:development:log_error_signature' => 'Signaturverifizierungsfehler protokollieren',
    'settings:activitypub:development:log_error_signature:help' => 'Protokolliert den Fehler, wenn die Signatur für eingehende Anfragen nicht verifiziert werden kann.',
    'settings:activitypub:development:log_activity_error' => 'Aktivitätsfehler protokollieren',
    'settings:activitypub:development:log_activity_error:help' => 'Protokolliert Fehler, die mit der ActivityPub-Aktivität zusammenhängen.',

    // SERVICES
    'activitypub:keys:generate:entity:error' => 'Fehler beim Erstellen der Schlüssel: Dies kann durch ein Problem mit Datei- oder Verzeichnisberechtigungen verursacht werden. Prüfen Sie die Logs oder fragen Sie einen Administrator.',
    'activitypub:keys:generate:error' => 'Fehler beim Generieren der Schlüssel: %s',
    'activitypub:keys:generate:move:error' => "Die angegebene Datei '%s' konnte nicht nach '%s' verschoben werden.",
    'activitypub:keys:generate:copy:error' => "Die Quelldatei '%s' konnte nach dem Kopieren nach '%s' nicht gelöscht werden.",
    'activitypub:keys:signature:create:error' => 'Fehler beim Erstellen der Signatur: %s',
    'activitypub:keys:signature:verify:error' => 'Ausnahme bei der Signaturprüfung: %s',
    'activitypub:process:collection:error' => 'ProcessCollectionService - Array erwartet, $item erhalten',

    // USERS
    'settings:activitypub:user:enable_activitypub' => 'ActivityPub aktivieren',
    'settings:activitypub:user:enable_activitypub:help' => 'Sie können Inhalte auf Mastodon und anderen föderierten Plattformen verfolgen, die <a href="https://activitypub.rocks/">ActivityPub</a> unterstützen.',
    'settings:activitypub:user:enable_discoverable' => 'Profil und Beiträge in Entdeckungsalgorithmen anzeigen',
    'settings:activitypub:user:enable_discoverable:help' => 'Ihre öffentlichen Beiträge und Ihr Profil können auf föderierten Plattformen vorgestellt oder empfohlen werden, und Ihr Profil kann anderen Benutzern vorgeschlagen werden.',
    'settings:activitypub:user:domains' => 'Domänen steuern',
    'settings:activitypub:user:domains:help' => '<p>Whitelisted Domains haben Priorität: wenn beide Felder ausgefüllt sind, wird die Whitelist bevorzugt, aber geblockte werden ignoriert.</p>
<div>Globale Einstellungen haben Vorrang vor Benutzereinstellungen: </div>
<div>- wenn eine Domain global blockiert ist, wird Ihre Whitelist mit dieser Domain ignoriert; </div>
- wenn eine Domain global erlaubt ist, wird Ihre Blacklist mit dieser Domain ignoriert.',
    'settings:activitypub:user:whitelisted_domains' => 'Whitelisted Domains',
    'settings:activitypub:user:whitelisted_domains:help' => 'Erlauben Sie Domains, Anfragen an Ihren Posteingang zu senden. Geben Sie Domains zeilenweise ein. <div>%s</div>',
    'settings:activitypub:user:blocked_domains' => 'Geblockte Domains',
    'settings:activitypub:user:blocked_domains:help' => 'Blockieren Sie Domains, Anfragen an Ihren Posteingang zu senden. Geben Sie Domains zeilenweise ein. <div>%s</div>',
    'activitypub:global_whitelisted_domains' => 'Global whitelisted Domains',
    'activitypub:global_blocked_domains' => 'Global geblockte Domains',

    'activitypub:user:is_actor:header' => 'Ihre Fediverse-Kennung für diese App ist <strong>%s</strong>. Versuchen Sie, <em>%s</em> in Mastodon oder anderen föderierten Plattformen zu suchen.',
    'activitypub:user:disable' => 'ActivityPub ist für Ihr Konto nicht aktiviert. <a href="%s">ActivityPub aktivieren</a>',
    'activitypub:user' => 'ActivityPub',
    'activitypub:user:settings' => 'ActivityPub-Werkzeug',

    'activitypub:user:follow' => 'Folgen',
    'activitypub:user:follow:title' => 'ActivityPub Folgen @%s',
    'activitypub:user:follow:label' => 'Handle',
    'activitypub:user:follow:help' => 'Sie können einem Benutzer von Mastodon oder einer anderen ähnlichen App folgen, die ActivityPub verwendet. Suchen Sie nach dem Profil (%s) von Ihrer Instanz, oder geben Sie Ihren Benutzernamen hier ein und klicken Sie auf die Folgen-Schaltfläche.',
    'activitypub:user:follow:submit' => 'Zum Folgen fortfahren',
    'activitypub:user:follow:endpoint' => 'Endpunkt - %s',
    'activitypub:user:follow:fail' => 'Ihr Abonnement-Endpunkt konnte nicht gefunden werden.',
    'activitypub:user:follow:error:handle' => 'Ihr Benutzername ist erforderlich',
    'activitypub:user:follow:error:local_actor' => 'Lokaler Akteur nicht gefunden',
    'activitypub:user:follow:error:object' => 'Lokaler Akteur oder Objekt nicht gefunden',
    'activitypub:user:follow:error:endpoint' => 'Fehler beim Abrufen des Abonnement-Endpunkts: %s',
    'activitypub:user:follow:error:domain' => 'Die entfernte Instanz ist blockiert',

    'activitypub:user:unfollow' => 'Entfolgen',
    'activitypub:user:pending' => 'Ausstehend',

    'activitypub:follow:subject' => 'Neuer Follower',
    'activitypub:follow:body' => "%s folgt Ihnen auf %s

Um den Follower anzuzeigen, tippen Sie hier:
%s",

    'activitypub:user:remove:remote_friend:failure' => 'Fehler beim Löschen der remote_friend-Beziehung mit lokalem Benutzer %s',

    // GROUPS
    'groups:tool:activitypub' => 'ActivityPub aktivieren',
    'groups:tool:activitypub:description' => 'ActivityPub erlauben, sich mit dieser Gruppe zu verbinden und zu interagieren.',

    'groups:tool:activitypub:settings:enable_activitypub' => 'ActivityPub aktivieren',
    'groups:tool:activitypub:settings:enable_activitypub:help' => 'Sie können Inhalte auf Mastodon und anderen föderierten Plattformen verfolgen, die <a href="https://activitypub.rocks/">ActivityPub</a> unterstützen.',
    'groups:tool:activitypub:settings:enable_discoverable' => 'Profil und Beiträge in Entdeckungsalgorithmen anzeigen',
    'groups:tool:activitypub:settings:enable_discoverable:help' => 'Öffentliche Beiträge und das Profil der Gruppe können auf föderierten Plattformen vorgestellt oder empfohlen werden, und das Profil der Gruppe kann anderen Gruppen und Benutzern vorgeschlagen werden.',

    'groups:tool:activitypub:settings:domains' => 'Domänen steuern',
    'groups:tool:activitypub:settings:domains:help' => '<p>Whitelisted Domains haben Priorität: wenn beide Felder ausgefüllt sind, wird die Whitelist bevorzugt, aber geblockte werden ignoriert.</p>
<div>Globale Einstellungen haben Vorrang vor Gruppeneinstellungen: </div>
<div>- wenn eine Domain global blockiert ist, wird Ihre Whitelist mit dieser Domain ignoriert;</div>
- wenn eine Domain global erlaubt ist, wird Ihre Blacklist mit dieser Domain ignoriert.',
    'groups:tool:activitypub:settings:whitelisted_domains' => 'Whitelisted Domains',
    'groups:tool:activitypub:settings:whitelisted_domains:help' => 'Erlauben Sie Domains, Anfragen an Ihren Posteingang zu senden. Geben Sie Domains zeilenweise ein. <div>%s</div>',

    'groups:tool:activitypub:settings:blocked_domains' => 'Geblockte Domains',
    'groups:tool:activitypub:settings:blocked_domains:help' => 'Blockieren Sie Domains, Anfragen an Ihren Posteingang zu senden. Geben Sie Domains zeilenweise ein. <div>%s</div>',

    'activitypub:group:settings' => 'ActivityPub-Werkzeug',
    'activitypub:group:settings:group' => '"%s" Gruppe ActivityPub-Werkzeug',
    'activitypub:group:settings:save' => 'Gruppeneinstellungen gespeichert.',
    'activitypub:group:settings:error' => 'Fehler beim Speichern.',
    'activitypub:group:disable' => 'ActivityPub-Werkzeug deaktiviert. Aktivieren Sie das Werkzeug in den <a href="%s">Gruppeneinstellungen</a>',

    'activitypub:group:join' => 'Gruppe beitreten',
    'activitypub:group:pending' => 'Ausstehend',
    'activitypub:group:join:title' => 'Gruppe "%s" beitreten',
    'activitypub:group:join:label' => 'Handle',
    'activitypub:group:join:help' => 'Sie können einer Gruppe von Mastodon oder einer anderen ähnlichen App beitreten, die ActivityPub verwendet. Suchen Sie nach dem Gruppenprofil (%s) von Ihrer Instanz, oder geben Sie Ihren Benutzernamen hier ein und klicken Sie auf die Beitreten-Schaltfläche.',
    'activitypub:group:join:submit' => 'Zum Beitritt fortfahren',
    'activitypub:group:join:endpoint' => 'Endpunkt - %s',
    'activitypub:group:join:fail' => 'Ihr Abonnement-Endpunkt konnte nicht gefunden werden.',
    'activitypub:group:join:error:handle' => 'Ihr Benutzername ist erforderlich',
    'activitypub:group:join:error:local_actor' => 'Lokaler Akteur nicht gefunden',
    'activitypub:group:join:error:endpoint' => 'Fehler beim Abrufen des Abonnement-Endpunkts: %s',
    'activitypub:group:join:error:object' => 'Lokaler Akteur oder Objekt nicht gefunden',
    'activitypub:group:join:error:domain' => 'Die entfernte Instanz ist blockiert',

    'activitypub:group:join:subject' => 'Neues Gruppenmitglied',
    'activitypub:group:join:body' => "%s auf %s ist der Gruppe %s beigetreten

Um das Gruppenmitglied anzuzeigen, tippen Sie hier:
%s",

    'activitypub:group:request:subject' => 'Neue Anfrage zum Beitritt zur Gruppe',
    'activitypub:group:request:body' => "%s auf %s hat darum gebeten, der Gruppe %s beizutreten

Um das Profil anzuzeigen, tippen Sie hier:
%s",

    'activitypub:group:remove:remote_member:failure' => 'Fehler beim Löschen der remote_member-Beziehung mit der lokalen Gruppe %s',

    // INBOX
    'activitypub:inbox:signature:exception' => 'Posteingang Signatur/Followee-Ausnahme: %s',
    'activitypub:inbox:unsaved' => 'Einige Aktivitäten wurden nicht gespeichert - Nutzlast: %s',
    'activitypub:inbox:update:error' => 'Fehler beim Aktualisieren der bestehenden Aktivität: %s',
    'activitypub:inbox:general:error' => 'Allgemeiner Posteingang-Fehler: %s - %s',
    'activitypub:inbox:general:exception' => 'Allgemeine Posteingang-Ausnahme in %s Zeile %s für %s: %s',
    'activitypub:inbox:general:payload' => 'Posteingang-Nutzlast: %s',
    'activitypub:inbox:general:blocked' => 'Im Posteingang blockiert: %s',
    'activitypub:inbox:general:payload:empty' => 'Nutzlast muss bereitgestellt werden. JSON: %s',
    'activitypub:inbox:general:payload:wrong_type' => 'Falscher Aktivitäten-Typ in der Nutzlast. Muss sein: %s Rückgabe: %s',
    'activitypub:inbox:general:payload:empty:actor' => 'Kein Akteur oder ID in der Nutzlast: %s',

    'activitypub:inbox:post_save:accept:error' => 'Fehler beim Speichern der Accept-Aktivität für diese Aktivität: %s',
    'activitypub:inbox:post_save:move:error' => 'Fehler beim Speichern der Move-Aktivität für diese Aktivität: %s',

    // OUTBOX
    'activitypub:outbox:follow:success' => 'Follow-Anfrage wurde gesendet',
    'activitypub:outbox:follow:error' => 'Fehler beim Speichern der Follow-Aktivität für die Freundschaftserstellung: Lokaler Benutzer - %s, Föderierter Benutzer - %s',
    'activitypub:outbox:join:success' => 'Join-Anfrage wurde gesendet',
    'activitypub:outbox:join:error' => 'Fehler beim Speichern der Join-Aktivität für die Mitgliedserstellung: Lokaler Benutzer - %s, Föderierte Gruppe - %s',
    'activitypub:outbox:undo:error' => 'Fehler beim Speichern der Undo-Aktivität für die Freundschaftslöschung: Lokaler Benutzer - %s, Föderierter Benutzer - %s',
    'activitypub:outbox:post_proccess:announce:error' => 'Fehler bei der Nachbearbeitung der Announce-Aktivität für diese Aktivität: %s',
    'activitypub:outbox:import_feed:created' => '%s FederatedObject wurden von URL erstellt: %s',
    'activitypub:outbox:import_feed:error:outbox_url' => 'ActivityPub konnte die Postausgangsseite nicht finden. URL: %s',
    'activitypub:outbox:import_feed:error:first_page' => 'ActivityPub konnte die erste Postausgangsseite nicht finden. URL: %s',

    // ACTIVITY
    'item:object:activitypub_activity' => 'ActivityPub-Aktivität',
    'collection:object:activitypub_activity' => 'ActivityPub-Aktivitäten',
    'activitypub_activity:none' => 'Keine ActivityPub-Aktivitäten gefunden.',
    'activitypub_activity:count' => 'Elemente in der Warteschlange: %s',

    'activitypub:activitypub_activity' => 'ActivityPub-Aktivität %s',
    'activitypub:activitypub_activity:save:error' => 'ActivityPub-Aktivität kann nicht auf %s gespeichert werden',

    'activitypub:activitypub_activity:edit' => 'Aktivität bearbeiten',
    'activitypub:activitypub_activity:edit:success' => 'ActivityPub-Aktivität gespeichert.',
    'activitypub:activitypub_activity:edit:error' => 'ActivityPub-Aktivität kann nicht gespeichert werden.',

    'activitypub:reply:by' => 'Antwort von %s',
    'activitypub:reply:on' => 'Antwort auf %s',
    'activitypub:reply:on:this' => 'Dies ist eine Antwort auf %s',

    'activitypub:interactions:error' => 'Ihr Abonnement-Endpunkt konnte nicht gefunden werden.',
    'activitypub:interactions:no_object' => 'Objekt konnte nicht gefunden werden.',
    'activitypub:interactions:no_valid' => 'Akteur-Kennung ist nicht gültig.',
    'activitypub:interactions:domain' => 'Die entfernte Instanz ist blockiert.',
    'activitypub:interactions:no_type' => 'Typ des Objekts konnte nicht gefunden werden.',
    'activitypub:interactions:activity' => 'ActivityPub-Aktivität kann nicht gespeichert werden. Bitte versuchen Sie es erneut.',
    'activitypub:interactions:success' => 'Sie haben erfolgreich eine Anfrage an %s gesendet. Bitte warten Sie auf eine Antwort. Sie werden darüber benachrichtigt werden.',

    'activitypub:resolve:service:domain_blocked' => 'Domain %s ist global blockiert.',
    'activitypub:resolve:service:invalid_url' => 'URL %s ist nicht gültig.',
    'activitypub:resolve:service:bad_response' => 'Ungültige Antwort von URL %s',

    'activitypub:private:subject' => 'Neue private Erwähnung aus dem Fediverse',
    'activitypub:private:body' => "%s schrieb:

%s

<p>%s</p>

Um das Original anzuzeigen, tippen Sie hier:
%s",

    'activitypub:attachment' => 'Anhang',

    'activitypub:events:activity:delete:error' => 'Fehler beim Erstellen der Delete-Ausgangsaktivität für diese GUID: %s',

    // Collections
    'item:user:federated' => 'Entfernter Benutzer',
    'collection:user:federated' => 'Entfernte Benutzer',

    'item:group:federated' => 'Entfernte Gruppe',
    'collection:group:federated' => 'Entfernte Gruppen',

    'item:object:federated' => 'Entferntes Objekt',
    'collection:object:federated' => 'Entfernte Objekte',

    'edit:user:federated' => 'Profil bearbeiten',

    'activitypub:post:federated' => 'Beitrag von %s',
    'activitypub:post:federated:on' => 'auf %s',

    'activitypub:object:save:error' => 'Fehler beim Speichern des Objekts auf diesem: %s',

    'activitypub:search' => 'Suche im Fediverse',
    'activitypub:search:label' => 'Suchen oder URL einfügen',
    'activitypub:search:help' => 'Suche nach entfernten Aktivitäten und Akteuren. 
Die ActivityPub-Suche sucht nach entfernten Benutzern als @name@example.com, name@example.com oder https://example.com/path_to/user.
Sie sucht auch nach entfernten Aktivitäten anhand der Kennungs-URL.',
    'activitypub:search:no_results' => 'Keine Ergebnisse.',
    'activitypub:search:error:query' => 'Bitte geben Sie eine gültige Suchanfrage ein',
    'process:searching' => 'Suchen',
    'activitypub:search:remote_url' => 'Auf Remote-URL anzeigen',

    // river
    'river:object:federated:create' => '%s hat ein %s veröffentlicht',
    'river:object:federated:comment' => '%s hat auf %s kommentiert',

    //members
    'collection:user:user:local' => 'Lokal',
    'members:title:local' => 'Lokale Mitglieder',
    'collection:user:user:remote' => 'Entfernt',
    'members:title:remote' => 'Entfernte Mitglieder',
];