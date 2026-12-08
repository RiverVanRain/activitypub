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
    'activitypub:webfinger:resource:empty' => 'Risorsa non valida',
    'activitypub:webfinger:resource:no_match' => "L'host richiesto - %s non corrisponde all'host effettivo - %s",
    'activitypub:webfinger:resource:no_user' => 'Accesso negato per l\'account richiesto',

    // GENERAL
    'admin:activitypub' => 'ActivityPub',
    'settings:activitypub' => 'ActivityPub',

    'admin:activitypub:settings' => 'Configurazione di base',
    'settings:activitypub:settings' => 'Configurazione di base',

    'settings:activitypub:permissions' => 'Permessi',
    'settings:activitypub:permissions:enable_activitypub' => 'Consenti agli utenti di abilitare ActivityPub per il loro account',
    'settings:activitypub:permissions:enable_group' => 'Abilita ActivityPub per i Gruppi',
    'settings:activitypub:permissions:resolve_remote' => 'Consenti agli utenti di risolvere attività e attori remoti',
    'settings:activitypub:permissions:resolve_remote:help' => 'Se non abilitato, la ricerca remota nel modulo di ricerca non sarà possibile.',
    'admin:activitypub:types' => 'Tipi',
    'settings:activitypub:types:core' => 'Tipi principali',
    'settings:activitypub:types:dynamic' => 'Tipi dinamici',
    'settings:activitypub:types:select' => '- Seleziona -',

    'activitypub:object:aptype' => 'Oggetto ActivityPub: %s',

    'settings:activitypub:types:dynamic:subtype' => 'Oggetto Elgg',
    'settings:activitypub:types:dynamic:aptype' => 'Oggetto ActivityPub',

    'admin:activitypub:activities' => 'Attività',
    'activitypub:activities:guid' => 'GUID',
    'activitypub:activities:created' => 'Creato',
    'activitypub:activities:collection' => 'Raccolta',
    'activitypub:activities:activity_type' => 'Tipo',
    'activitypub:activities:actor' => 'Attore',
    'activitypub:activities:activity_object' => 'Oggetto',
    'activitypub:activities:queued' => 'In coda',
    'activitypub:activities:processed' => 'Elaborato',
    'activitypub:activities:status' => 'Stato',
    'activitypub:activities:actions' => 'Azioni',

    'activitypub:activities:published' => 'Pubblicato',
    'activitypub:activities:unpublished' => 'Non pubblicato',
    'activitypub:activities:none' => 'Nessuna attività ActivityPub trovata',
    'activitypub:activities:friendlytime' => 'd/m/Y - H:i',

    'settings:activitypub:global' => 'Controlla i domini',
    'settings:activitypub:global:help' => 'I domini nella whitelist hanno priorità: 
	<div>- se entrambi i campi sono compilati, la whitelist sarà preferita ma i domini bloccati saranno ignorati;</div>
- se solo la whitelist è compilata, solo i domini in questa lista saranno consentiti globalmente.',
    'settings:activitypub:global:whitelisted_domains' => 'Domini whitelistati globalmente',
    'settings:activitypub:global:whitelisted_domains:help' => 'Consenti ai domini di inviare richieste alla tua app. Inserisci i domini uno per riga.',
    'settings:activitypub:global:blocked_domains' => 'Domini bloccati globalmente',
    'settings:activitypub:global:blocked_domains:help' => 'Blocca i domini dall\'invio di richieste alla tua app. Inserisci i domini uno per riga.',

    'settings:activitypub:content' => 'Contenuto',
    'settings:activitypub:content:remote_user_searchable' => 'Utenti remoti ricercabili',
    'settings:activitypub:content:remote_user_searchable:help' => 'Se abilitato, gli utenti locali possono cercare gli utenti remoti sull\'app Elgg.',
    'settings:activitypub:content:remote_group_searchable' => 'Gruppi remoti ricercabili',
    'settings:activitypub:content:remote_group_searchable:help' => 'Se abilitato, gli utenti locali possono cercare i gruppi remoti sull\'app Elgg.',
    'settings:activitypub:content:remote_object_searchable' => 'Oggetti remoti ricercabili',
    'settings:activitypub:content:remote_object_searchable:help' => 'Se abilitato, gli utenti locali possono cercare gli oggetti remoti sull\'app Elgg.',
    'settings:activitypub:content:objects_slugs' => 'Aggiungi slug URL oggetti',
    'settings:activitypub:content:objects_slugs:help' => 'Per le attività, verificheremo la presenza dei nomi dei sottotipi nei link. Di solito, questo nome è equivalente al sottotipo, ad esempio in "domain.com/blog/view/123/title-of-the-post/", "blog" significa il sottotipo "blog". Ma a volte i link possono avere altri nomi, ad esempio in "domain.com/stories/view/123/title-of-the-post/" "stories" non è equivalente al sottotipo "story". In questi casi, specifica questi slug URL qui. Separa le parole con le virgole.',

    'settings:activitypub:outbox' => 'Posta in uscita',
    'settings:activitypub:outbox:process_outbox_handler' => 'Invia attività',
    'settings:activitypub:outbox:process_outbox_handler:help' => 'Le attività nella Posta in uscita non vengono inviate immediatamente, ma vengono preparate e memorizzate in una coda.',
    'settings:activitypub:outbox:remove_outbox_activities' => 'Rimuovi attività non pubblicate',
    'settings:activitypub:outbox:remove_outbox_activities:help' => 'Rimuove le attività in coda, non elaborate e non pubblicate nella Posta in uscita dopo un giorno quando qualcosa non va con esse. Lascia disabilitato per tenerle tutte.',

    'settings:activitypub:inbox' => 'Posta in arrivo',
    'settings:activitypub:inbox:process_inbox_handler' => 'Elabora in entrata',
    'settings:activitypub:inbox:process_inbox_handler:help' => 'Le attività nella Posta in arrivo che devono essere elaborate (es. Create, con o senza risposta) non vengono elaborate immediatamente, ma vengono memorizzate in una coda.',
    'settings:activitypub:inbox:remove_inbox_activities' => 'Rimuovi attività non pubblicate',
    'settings:activitypub:inbox:remove_inbox_activities:help' => 'Rimuove le attività in coda, non elaborate e non pubblicate nella Posta in arrivo dopo un giorno quando qualcosa non va con esse. Lascia disabilitato per tenerle tutte.',
    'settings:activitypub:inbox:import_inbox' => 'Intervallo per importare le Poste in arrivo',
    'settings:activitypub:inbox:import_inbox:help' => "<div>Se la tua Posta in arrivo non riceve attività dall\'utente remoto, puoi importarla forzatamente. Imposta l\'intervallo in cui il cron controllerà tutte le caselle di uscita di tutti gli utenti remoti che seguono i tuoi utenti locali. Per impostazione predefinita, l\'importazione è disabilitata.</div>
Nota: Ciò potrebbe aumentare il carico sul tuo server.",

    'settings:activitypub:server' => 'Server',
    'settings:activitypub:server:instance' => 'Parametri istanza',
    'settings:activitypub:server:instance:host' => 'host',
    'settings:activitypub:server:instance:host:help' => 'Il nome host predefinito è localhost. Se vuoi essere raggiungibile dalla rete, puoi passare un nome host personalizzato.',
    'settings:activitypub:server:instance:port' => 'porta',
    'settings:activitypub:server:instance:port:help' => 'La porta predefinita è 443. Se vuoi personalizzarla, puoi passare un parametro di porta.',
    'settings:activitypub:server:instance:types' => 'tipi',
    'settings:activitypub:server:instance:types:help' => "Questa opzione comunica all'istanza quale comportamento adottare quando viene incontrata una proprietà sconosciuta o un tipo non definito. 
<div>Per impostazione predefinita, un'istanza è configurata in modalità 'stretta'.</div>
<div>Quando viene incontrato un tipo non standard, se non è definito come un dialetto, viene lanciata un'eccezione.</div>
<div>Ciò può essere bloccante se stai lavorando con molti tipi di federazioni.</div>
<div>Pertanto, puoi configurare la tua istanza con un requisito meno restrittivo in due modi:</div>
<div>- ignore : i tipi e le proprietà non standard vengono ignorati</div>
- include: i tipi e le proprietà non standard vengono impostati e creati al volo.
",
    'settings:activitypub:server:instance:types:strict' => 'stretto',
    'settings:activitypub:server:instance:types:ignore' => 'ignora',
    'settings:activitypub:server:instance:types:include' => 'includi',
    'settings:activitypub:server:http' => 'Parametri HTTP',
    'settings:activitypub:server:http:timeout' => 'timeout (in secondi)',
    'settings:activitypub:server:http:timeout:help' => 'Il timeout predefinito per le richieste HTTP è di 10 secondi.',
    'settings:activitypub:server:http:retries' => 'tentativi',
    'settings:activitypub:server:http:sleep' => 'pausa (in secondi)',
    'settings:activitypub:server:http:sleep:help' => "Altri server federati potrebbero avere alcuni problemi e rispondere con errori HTTP (5xx).
<div>L'istanza del server potrebbe riprovare a raggiungere un'altra istanza. </div>
<div>Per impostazione predefinita, effettuerà 2 ulteriori tentativi ('tentativi') con 5 secondi tra ('pausa') ciascuno prima di fallire.</div>
Impostare su 0 farebbe sì che non riprovi mai a trasmettere il suo messaggio.",
    'settings:activitypub:server:cache' => 'Parametri cache',
    'settings:activitypub:server:cache:enable' => 'Abilita cache',
    'settings:activitypub:server:cache:enable:help' => "Il tipo di cache predefinito è 'file system'. La cache è attivata per impostazione predefinita.
<div>Puoi disabilitare la memorizzazione nella cache degli oggetti con il parametro 'enabled'.</div>",
    'settings:activitypub:server:cache:ttl' => 'ttl (in secondi)',
    'settings:activitypub:server:cache:ttl:help' => "Il Time To Live (TTL) di un elemento è la quantità di tempo in secondi tra quando quell'elemento viene memorizzato e quando è considerato obsoleto.
<div>Il valore predefinito è 3600.</div>",

    'settings:activitypub:development' => 'Sviluppo',
	'settings:activitypub:development:help' => 'I log sono salvati in '. elgg_get_data_path() . 'activitypub/logs/',
    'settings:activitypub:development:server_logger' => 'Output log server',
    'settings:activitypub:development:server_logger:help' => 'Per impostazione predefinita, il driver è Monolog\\Logger. A volte, a scopo di test, potrebbe essere appropriato abilitare l\'output del log.',
    'settings:activitypub:development:log_general_inbox_error' => 'Registra errori di richiesta generali',
    'settings:activitypub:development:log_general_inbox_error:help' => 'Registra l\'errore quando qualcosa va completamente storto nella Posta in arrivo, richieste di interazione.',
    'settings:activitypub:development:log_error_signature' => 'Registra errore verifica firma',
    'settings:activitypub:development:log_error_signature:help' => 'Registra l\'errore quando la firma non può essere verificata per le richieste in entrata.',
    'settings:activitypub:development:log_activity_error' => 'Registra errore attività',
    'settings:activitypub:development:log_activity_error:help' => 'Registra errori relativi all\'attività ActivityPub.',

    // SERVICES
    'activitypub:keys:generate:entity:error' => 'Errore durante la creazione delle chiavi: ciò potrebbe essere causato da un problema con i permessi di file o directory. Controlla i log o chiedi a un amministratore.',
    'activitypub:keys:generate:error' => 'Errore nella generazione delle chiavi: %s',
    'activitypub:keys:generate:move:error' => "Il file specificato '%s' non è stato possibile spostarlo in '%s'.",
    'activitypub:keys:generate:copy:error' => "Il file sorgente '%s' non è stato possibile scollegarlo dopo la copia in '%s'.",
    'activitypub:keys:signature:create:error' => 'Errore nella creazione della firma: %s',
    'activitypub:keys:signature:verify:error' => 'Eccezione di verifica firma: %s',
    'activitypub:process:collection:error' => 'ProcessCollectionService - array previsto, ricevuto $item',

    // USERS
    'settings:activitypub:user:enable_activitypub' => 'Abilita ActivityPub',
    'settings:activitypub:user:enable_activitypub:help' => 'Potrai seguire contenuti su Mastodon e altre piattaforme federate che supportano <a href="https://activitypub.rocks/">ActivityPub</a>.',
    'settings:activitypub:user:enable_discoverable' => 'Metti in evidenza profilo e post negli algoritmi di scoperta',
    'settings:activitypub:user:enable_discoverable:help' => 'I tuoi post pubblici e il tuo profilo potrebbero essere messi in evidenza o consigliati su piattaforme federate e il tuo profilo potrebbe essere suggerito ad altri utenti.',
    'settings:activitypub:user:domains' => 'Controlla i domini',
    'settings:activitypub:user:domains:help' => '<p>I domini nella whitelist hanno priorità: se entrambi i campi sono compilati, la whitelist sarà preferita ma i domini bloccati saranno ignorati.</p>
<div>Le impostazioni globali hanno priorità sulle impostazioni utente: </div>
<div>- se un dominio è bloccato globalmente, la tua whitelist con questo dominio verrà ignorata; </div>
- se un dominio è consentito globalmente, la tua blacklist con questo dominio verrà ignorata.',
    'settings:activitypub:user:whitelisted_domains' => 'Domini whitelistati',
    'settings:activitypub:user:whitelisted_domains:help' => 'Consenti ai domini di inviare richieste alla tua Posta in arrivo. Inserisci i domini uno per riga. <div>%s</div>',
    'settings:activitypub:user:blocked_domains' => 'Domini bloccati',
    'settings:activitypub:user:blocked_domains:help' => 'Blocca i domini dall\'invio di richieste alla tua Posta in arrivo. Inserisci i domini uno per riga. <div>%s</div>',
    'activitypub:global_whitelisted_domains' => 'Domini whitelistati globalmente',
    'activitypub:global_blocked_domains' => 'Domini bloccati globalmente',

    'activitypub:user:is_actor:header' => 'Il tuo identificatore Fediverse per questa app è <strong>%s</strong>. Prova a inserire <em>%s</em> nella ricerca di Mastodon o altre piattaforme federate.',
    'activitypub:user:disable' => 'ActivityPub non è abilitato per il tuo account. <a href="%s">Abilita ActivityPub</a>',
    'activitypub:user' => 'ActivityPub',
    'activitypub:user:settings' => 'Strumento ActivityPub',

    'activitypub:user:follow' => 'Segui',
    'activitypub:user:follow:title' => 'Segui ActivityPub @%s',
    'activitypub:user:follow:label' => 'Handle',
    'activitypub:user:follow:help' => 'Puoi seguire un utente di Mastodon o qualsiasi altra app simile che utilizza ActivityPub. Cerca il profilo (%s) dalla tua istanza, o inserisci il tuo nome utente qui e premi il tasto Segui.',
    'activitypub:user:follow:submit' => 'Procedi a seguire',
    'activitypub:user:follow:endpoint' => 'Endpoint - %s',
    'activitypub:user:follow:fail' => 'Impossibile trovare il tuo endpoint di sottoscrizione.',
    'activitypub:user:follow:error:handle' => 'Il tuo nome utente è richiesto',
    'activitypub:user:follow:error:local_actor' => 'Attore locale non trovato',
    'activitypub:user:follow:error:object' => 'Attore locale o oggetto non trovato',
    'activitypub:user:follow:error:endpoint' => 'Errore nell\'ottenere l\'endpoint di sottoscrizione: %s',
    'activitypub:user:follow:error:domain' => 'L\'istanza remota è bloccata',

    'activitypub:user:unfollow' => 'Non seguire più',
    'activitypub:user:pending' => 'In attesa',

    'activitypub:follow:subject' => 'Nuovo follower',
    'activitypub:follow:body' => "%s ti segue su %s

Per visualizzare il follower, tocca qui:
%s",

    'activitypub:user:remove:remote_friend:failure' => 'Errore nella cancellazione della relazione remote_friend con l\'utente locale %s',

    // GROUPS
    'groups:tool:activitypub' => 'Abilita ActivityPub',
    'groups:tool:activitypub:description' => 'Consenti ad ActivityPub di connettersi e interagire con questo gruppo.',

    'groups:tool:activitypub:settings:enable_activitypub' => 'Abilita ActivityPub',
    'groups:tool:activitypub:settings:enable_activitypub:help' => 'Potrai seguire contenuti su Mastodon e altre piattaforme federate che supportano <a href="https://activitypub.rocks/">ActivityPub</a>.',
    'groups:tool:activitypub:settings:enable_discoverable' => 'Metti in evidenza profilo e post negli algoritmi di scoperta',
    'groups:tool:activitypub:settings:enable_discoverable:help' => 'I post pubblici e il profilo del gruppo potrebbero essere messi in evidenza o consigliati su piattaforme federate e il profilo del gruppo potrebbe essere suggerito ad altri gruppi e utenti.',

    'groups:tool:activitypub:settings:domains' => 'Controlla i domini',
    'groups:tool:activitypub:settings:domains:help' => '<p>I domini nella whitelist hanno priorità: se entrambi i campi sono compilati, la whitelist sarà preferita ma i domini bloccati saranno ignorati.</p>
<div>Le impostazioni globali hanno priorità sulle impostazioni del gruppo: </div>
<div>- se un dominio è bloccato globalmente, la tua whitelist con questo dominio verrà ignorata;</div>
- se un dominio è consentito globalmente, la tua blacklist con questo dominio verrà ignorata.',
    'groups:tool:activitypub:settings:whitelisted_domains' => 'Domini whitelistati',
    'groups:tool:activitypub:settings:whitelisted_domains:help' => 'Consenti ai domini di inviare richieste alla tua Posta in arrivo. Inserisci i domini uno per riga. <div>%s</div>',

    'groups:tool:activitypub:settings:blocked_domains' => 'Domini bloccati',
    'groups:tool:activitypub:settings:blocked_domains:help' => 'Blocca i domini dall\'invio di richieste alla tua Posta in arrivo. Inserisci i domini uno per riga. <div>%s</div>',

    'activitypub:group:settings' => 'Strumento ActivityPub',
    'activitypub:group:settings:group' => 'Strumento ActivityPub del gruppo "%s"',
    'activitypub:group:settings:save' => 'Impostazioni del gruppo salvate.',
    'activitypub:group:settings:error' => 'Errore di salvataggio.',
    'activitypub:group:disable' => 'Strumento ActivityPub disabilitato. Abilita lo strumento in <a href="%s">Impostazioni del gruppo</a>',

    'activitypub:group:join' => 'Unisciti al gruppo',
    'activitypub:group:pending' => 'In attesa',
    'activitypub:group:join:title' => 'Unisciti al gruppo "%s"',
    'activitypub:group:join:label' => 'Handle',
    'activitypub:group:join:help' => 'Puoi unirti a un gruppo da Mastodon o qualsiasi altra app simile che utilizza ActivityPub. Cerca il profilo del gruppo (%s) dalla tua istanza, o inserisci il tuo nome utente qui e premi il tasto Unisciti.',
    'activitypub:group:join:submit' => 'Procedi a unirti',
    'activitypub:group:join:endpoint' => 'Endpoint - %s',
    'activitypub:group:join:fail' => 'Impossibile trovare il tuo endpoint di sottoscrizione.',
    'activitypub:group:join:error:handle' => 'Il tuo nome utente è richiesto',
    'activitypub:group:join:error:local_actor' => 'Attore locale non trovato',
    'activitypub:group:join:error:endpoint' => 'Errore nell\'ottenere l\'endpoint di sottoscrizione: %s',
    'activitypub:group:join:error:object' => 'Attore locale o oggetto non trovato',
    'activitypub:group:join:error:domain' => 'L\'istanza remota è bloccata',

    'activitypub:group:join:subject' => 'Nuovo membro del gruppo',
    'activitypub:group:join:body' => "%s su %s si è unito al gruppo %s

Per visualizzare il membro del gruppo, tocca qui:
%s",

    'activitypub:group:request:subject' => 'Nuova richiesta di unirsi al gruppo',
    'activitypub:group:request:body' => "%s su %s ha chiesto di unirsi al gruppo %s

Per visualizzare il profilo, tocca qui:
%s",

    'activitypub:group:remove:remote_member:failure' => 'Errore nella cancellazione della relazione remote_member con il gruppo locale %s',

    // INBOX
    'activitypub:inbox:signature:exception' => 'Eccezione firma/followee della Posta in arrivo: %s',
    'activitypub:inbox:unsaved' => 'Alcune attività non sono state salvate - Payload: %s',
    'activitypub:inbox:update:error' => 'Errore aggiornamento attività esistente: %s',
    'activitypub:inbox:general:error' => 'Errore generale Posta in arrivo: %s - %s',
    'activitypub:inbox:general:exception' => 'Eccezione generale Posta in arrivo in %s riga %s per %s: %s',
    'activitypub:inbox:general:payload' => 'Payload Posta in arrivo: %s',
    'activitypub:inbox:general:blocked' => 'Bloccato nella Posta in arrivo: %s',
    'activitypub:inbox:general:payload:empty' => 'Il payload deve essere fornito. JSON: %s',
    'activitypub:inbox:general:payload:wrong_type' => 'Tipo di attività errato nel payload. Deve essere: %s Ritorno: %s',
    'activitypub:inbox:general:payload:empty:actor' => 'Nessun attore o id nel payload: %s',

    'activitypub:inbox:post_save:accept:error' => 'Errore nel salvataggio attività Accept per questa attività: %s',
    'activitypub:inbox:post_save:move:error' => 'Errore nel salvataggio attività Move per questa attività: %s',

    // OUTBOX
    'activitypub:outbox:follow:success' => 'Richiesta di seguito inviata',
    'activitypub:outbox:follow:error' => 'Errore nel salvataggio attività Follow per la creazione della relazione di amicizia: Utente locale - %s, Utente federato - %s',
    'activitypub:outbox:join:success' => 'Richiesta di iscrizione inviata',
    'activitypub:outbox:join:error' => 'Errore nel salvataggio attività Join per la creazione della membership: Utente locale - %s, Gruppo federato - %s',
    'activitypub:outbox:undo:error' => 'Errore nel salvataggio attività Undo per la cancellazione della relazione di amicizia: Utente locale - %s, Utente federato - %s',
    'activitypub:outbox:post_proccess:announce:error' => 'Errore post-elaborazione attività Announce per questa attività: %s',
    'activitypub:outbox:import_feed:created' => '%s FederatedObject sono stati creati dall\'URL: %s',
    'activitypub:outbox:import_feed:error:outbox_url' => 'ActivityPub non è riuscito a trovare la pagina di Posta in uscita. URL: %s',
    'activitypub:outbox:import_feed:error:first_page' => 'ActivityPub non è riuscito a trovare la prima pagina di Posta in uscita. URL: %s',

    // ACTIVITY
    'item:object:activitypub_activity' => 'Attività ActivityPub',
    'collection:object:activitypub_activity' => 'Attività ActivityPub',
    'activitypub_activity:none' => 'Nessuna attività ActivityPub trovata.',
    'activitypub_activity:count' => 'Elementi in coda: %s',

    'activitypub:activitypub_activity' => 'Attività ActivityPub %s',
    'activitypub:activitypub_activity:save:error' => 'Impossibile salvare l\'attività ActivityPub su %s',

    'activitypub:activitypub_activity:edit' => 'Modifica attività',
    'activitypub:activitypub_activity:edit:success' => 'Attività ActivityPub salvata.',
    'activitypub:activitypub_activity:edit:error' => 'Impossibile salvare l\'attività ActivityPub.',

    'activitypub:reply:by' => 'Risposta di %s',
    'activitypub:reply:on' => 'Risposta su %s',
    'activitypub:reply:on:this' => 'Questa è una risposta su %s',

    'activitypub:interactions:error' => 'Impossibile trovare il tuo endpoint di sottoscrizione.',
    'activitypub:interactions:no_object' => 'Impossibile trovare l\'oggetto.',
    'activitypub:interactions:no_valid' => 'L\'identificatore dell\'attore non è valido.',
    'activitypub:interactions:domain' => 'L\'istanza remota è bloccata.',
    'activitypub:interactions:no_type' => 'Impossibile trovare il tipo di oggetto.',
    'activitypub:interactions:activity' => 'Impossibile salvare l\'attività ActivityPub. Per favore riprova.',
    'activitypub:interactions:success' => 'Hai inviato con successo una richiesta a %s. Per favore attendi una risposta. Sarai avvisato al riguardo.',

    'activitypub:resolve:service:domain_blocked' => 'Il dominio %s è bloccato globalmente.',
    'activitypub:resolve:service:invalid_url' => 'L\'URL %s non è valido.',
    'activitypub:resolve:service:bad_response' => 'Risposta non valida dall\'URL %s',

    'activitypub:private:subject' => 'Nuova menzione privata da Fediverse',
    'activitypub:private:body' => "%s ha scritto:

%s

<p>%s</p>

Per visualizzare l'originale, tocca qui:
%s",

    'activitypub:attachment' => 'Allegato',

    'activitypub:events:activity:delete:error' => 'Errore nella creazione dell\'attività Delete di Posta in uscita per questo GUID: %s',

    // Collections
    'item:user:federated' => 'Utente remoto',
    'collection:user:federated' => 'Utenti remoti',

    'item:group:federated' => 'Gruppo remoto',
    'collection:group:federated' => 'Gruppi remoti',

    'item:object:federated' => 'Oggetto remoto',
    'collection:object:federated' => 'Oggetti remoti',

    'edit:user:federated' => 'Modifica Profilo',

    'activitypub:post:federated' => 'Post di %s',
    'activitypub:post:federated:on' => 'su %s',

    'activitypub:object:save:error' => 'Errore nel salvataggio dell\'oggetto su questo: %s',

    'activitypub:search' => 'Cerca in Fediverse',
    'activitypub:search:label' => 'Cerca o incolla URL',
    'activitypub:search:help' => 'Cerca attività e attori remoti. 
La ricerca ActivityPub cerca utenti remoti come @name@example.com, name@example.com o https://example.com/path_to/user.
Cerca anche attività remoti fornendo l\'URL identificativo.',
    'activitypub:search:no_results' => 'Nessun risultato.',
    'activitypub:search:error:query' => 'Fornisci una query di ricerca valida',
    'process:searching' => 'Ricerca',
    'activitypub:search:remote_url' => 'Visualizza sull\'URL remoto',

    // river
    'river:object:federated:create' => '%s ha pubblicato un %s',
    'river:object:federated:comment' => '%s ha commentato %s',

    //members
    'collection:user:user:local' => 'Locale',
    'members:title:local' => 'Membri locali',
    'collection:user:user:remote' => 'Remoto',
    'members:title:remote' => 'Membri remoti',
];