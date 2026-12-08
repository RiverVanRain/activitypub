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
    'activitypub:webfinger:resource:empty' => 'Ressource invalide',
    'activitypub:webfinger:resource:no_match' => "L'hôte demandé - %s ne correspond pas à l'hôte réel - %s",
    'activitypub:webfinger:resource:no_user' => 'Accès refusé pour le compte demandé',

    // GENERAL
    'admin:activitypub' => 'ActivityPub',
    'settings:activitypub' => 'ActivityPub',

    'admin:activitypub:settings' => 'Configuration de base',
    'settings:activitypub:settings' => 'Configuration de base',

    'settings:activitypub:permissions' => 'Permissions',
    'settings:activitypub:permissions:enable_activitypub' => 'Autoriser les utilisateurs à activer ActivityPub pour leur compte',
    'settings:activitypub:permissions:enable_group' => 'Activer ActivityPub pour les Groupes',
    'settings:activitypub:permissions:resolve_remote' => 'Autoriser les utilisateurs à résoudre les activités et acteurs distants',
    'settings:activitypub:permissions:resolve_remote:help' => 'Si non activé, la recherche distante dans le formulaire de recherche ne sera pas possible.',
    'admin:activitypub:types' => 'Types',
    'settings:activitypub:types:core' => 'Types principaux',
    'settings:activitypub:types:dynamic' => 'Types dynamiques',
    'settings:activitypub:types:select' => '- Sélectionner -',

    'activitypub:object:aptype' => 'Objet ActivityPub : %s',

    'settings:activitypub:types:dynamic:subtype' => 'Objet Elgg',
    'settings:activitypub:types:dynamic:aptype' => 'Objet ActivityPub',

    'admin:activitypub:activities' => 'Activités',
    'activitypub:activities:guid' => 'GUID',
    'activitypub:activities:created' => 'Créé',
    'activitypub:activities:collection' => 'Collection',
    'activitypub:activities:activity_type' => 'Type',
    'activitypub:activities:actor' => 'Acteur',
    'activitypub:activities:activity_object' => 'Objet',
    'activitypub:activities:queued' => 'En file d\'attente',
    'activitypub:activities:processed' => 'Traité',
    'activitypub:activities:status' => 'Statut',
    'activitypub:activities:actions' => 'Actions',

    'activitypub:activities:published' => 'Publié',
    'activitypub:activities:unpublished' => 'Non publié',
    'activitypub:activities:none' => 'Aucune activité ActivityPub trouvée',
    'activitypub:activities:friendlytime' => 'd/m/Y - H:i',

    'settings:activitypub:global' => 'Contrôler les domaines',
    'settings:activitypub:global:help' => 'Les domaines en liste blanche ont la priorité: 
	<div>- si les deux champs sont remplis, la liste blanche sera privilégiée mais les domaines bloqués seront ignorés;</div>
- si seule la liste blanche est remplie, seuls les domaines de cette liste seront autorisés globalement.',
    'settings:activitypub:global:whitelisted_domains' => 'Domaines whitelistés globalement',
    'settings:activitypub:global:whitelisted_domains:help' => 'Autoriser les domaines à envoyer des requêtes à votre application. Saisissez les domaines un par ligne.',
    'settings:activitypub:global:blocked_domains' => 'Domaines bloqués globalement',
    'settings:activitypub:global:blocked_domains:help' => 'Bloquer les domaines pour l\'envoi de requêtes à votre application. Saisissez les domaines un par ligne.',

    'settings:activitypub:content' => 'Contenu',
    'settings:activitypub:content:remote_user_searchable' => 'Utilisateurs distants recherchables',
    'settings:activitypub:content:remote_user_searchable:help' => 'Si activé, les utilisateurs locaux peuvent rechercher les utilisateurs distants sur l\'application Elgg.',
    'settings:activitypub:content:remote_group_searchable' => 'Groupes distants recherchables',
    'settings:activitypub:content:remote_group_searchable:help' => 'Si activé, les utilisateurs locaux peuvent rechercher les groupes distants sur l\'application Elgg.',
    'settings:activitypub:content:remote_object_searchable' => 'Objets distants recherchables',
    'settings:activitypub:content:remote_object_searchable:help' => 'Si activé, les utilisateurs locaux peuvent rechercher les objets distants sur l\'application Elgg.',
    'settings:activitypub:content:objects_slugs' => 'Ajouter des slugs d\'URL d\'objets',
    'settings:activitypub:content:objects_slugs:help' => 'Pour les activités, nous vérifierons la présence de noms de sous-types dans les liens. Généralement, ce nom est équivalent au sous-type, par exemple dans "domain.com/blog/view/123/title-of-the-post/", "blog" signifie le sous-type "blog". Mais parfois, les liens peuvent avoir d\'autres noms, par exemple dans "domain.com/stories/view/123/title-of-the-post/" "stories" ne sont pas équivalents au sous-type "story". Dans ces cas, précisez ces slugs d\'URL ici. Séparez les mots par des virgules.',

    'settings:activitypub:outbox' => 'Boîte d\'envoi',
    'settings:activitypub:outbox:process_outbox_handler' => 'Envoyer les activités',
    'settings:activitypub:outbox:process_outbox_handler:help' => 'Les activités dans la boîte d\'envoi ne sont pas envoyées immédiatement, mais sont préparées et stockées dans une file d\'attente.',
    'settings:activitypub:outbox:remove_outbox_activities' => 'Supprimer les activités non publiées',
    'settings:activitypub:outbox:remove_outbox_activities:help' => 'Supprime les activités en file d\'attente, non traitées et non publiées dans la boîte d\'envoi après un jour lorsqu\'un problème survient. Laissez désactivé pour les conserver toutes.',

    'settings:activitypub:inbox' => 'Boîte de réception',
    'settings:activitypub:inbox:process_inbox_handler' => 'Traiter les entrées',
    'settings:activitypub:inbox:process_inbox_handler:help' => 'Les activités dans la boîte de réception qui doivent être traitées (par ex. Create, avec ou sans réponse) ne sont pas traitées immédiatement, mais sont stockées dans une file d\'attente.',
    'settings:activitypub:inbox:remove_inbox_activities' => 'Supprimer les activités non publiées',
    'settings:activitypub:inbox:remove_inbox_activities:help' => 'Supprime les activités en file d\'attente, non traitées et non publiées dans la boîte de réception après un jour lorsqu\'un problème survient. Laissez désactivé pour les conserver toutes.',
    'settings:activitypub:inbox:import_inbox' => 'Intervalle d\'importation des boîtes de réception',
    'settings:activitypub:inbox:import_inbox:help' => "<div>Si votre boîte de réception ne reçoit pas d\'activité de l\'utilisateur distant, vous pouvez l\'importer de force. Définissez l\'intervalle auquel le cron vérifiera toutes les boîtes d\'envoi de tous les utilisateurs distants qui suivent vos utilisateurs locaux. Par défaut, l\'importation est désactivée.</div>
Note : Cela peut augmenter la charge sur votre serveur.",

    'settings:activitypub:server' => 'Serveur',
    'settings:activitypub:server:instance' => 'Paramètres d\'instance',
    'settings:activitypub:server:instance:host' => 'hôte',
    'settings:activitypub:server:instance:host:help' => 'Le nom d\'hôte par défaut est localhost. Si vous souhaitez être joignable depuis un réseau, vous pouvez transmettre un nom d\'hôte personnalisé.',
    'settings:activitypub:server:instance:port' => 'port',
    'settings:activitypub:server:instance:port:help' => 'Le port par défaut est 443. Si vous souhaitez le personnaliser, vous pouvez transmettre un paramètre de port.',
    'settings:activitypub:server:instance:types' => 'types',
    'settings:activitypub:server:instance:types:help' => "Cette option indique à l'instance quel comportement adopter lorsqu'une propriété inconnue ou un type indéfini est rencontré. 
<div>Par défaut, une instance est configurée en mode 'strict'.</div>
<div>Lorsqu'un type non standard est rencontré, s'il n'est pas défini comme un dialecte, une exception est levée.</div>
<div>Cela peut être bloquant si vous travaillez avec de nombreux types de fédérations.</div>
<div>Vous pouvez donc configurer votre instance avec une exigence moins stricte de deux manières:</div>
<div>- ignore : les types et propriétés non standard sont ignorés</div>
- include: les types et propriétés non standard sont définis et créés à la volée.
",
    'settings:activitypub:server:instance:types:strict' => 'strict',
    'settings:activitypub:server:instance:types:ignore' => 'ignorer',
    'settings:activitypub:server:instance:types:include' => 'inclure',
    'settings:activitypub:server:http' => 'Paramètres HTTP',
    'settings:activitypub:server:http:timeout' => 'délai d\'attente (en secondes)',
    'settings:activitypub:server:http:timeout:help' => 'Le délai d\'attente par défaut pour les requêtes HTTP est de 10 secondes.',
    'settings:activitypub:server:http:retries' => 'essais',
    'settings:activitypub:server:http:sleep' => 'pause (en secondes)',
    'settings:activitypub:server:http:sleep:help' => "D'autres serveurs fédérés peuvent rencontrer des problèmes et répondre avec des erreurs HTTP (5xx).
<div>L'instance de serveur peut tenter de joindre une autre instance. </div>
<div>Par défaut, il effectuera 2 tentatives supplémentaires ('essais') avec 5 secondes entre ('pause') chacune avant d'échouer.</div>
La définition à 0 ferait qu'il ne réessaierait jamais de transmettre son message.",
    'settings:activitypub:server:cache' => 'Paramètres de cache',
    'settings:activitypub:server:cache:enable' => 'Activer le cache',
    'settings:activitypub:server:cache:enable:help' => "Le type de cache par défaut est 'système de fichiers'. Le cache est activé par défaut.
<div>Vous pouvez désactiver la mise en cache des objets avec le paramètre 'enabled'.</div>",
    'settings:activitypub:server:cache:ttl' => 'durée de vie (en secondes)',
    'settings:activitypub:server:cache:ttl:help' => "La durée de vie (TTL) d'un élément est le temps en secondes entre le moment où cet élément est stocké et celui où il est considéré comme obsolète.
<div>La valeur par défaut est 3600.</div>",

    'settings:activitypub:development' => 'Développement',
	'settings:activitypub:development:help' => 'Les journaux sont enregistrés dans '. elgg_get_data_path() . 'activitypub/logs/',
    'settings:activitypub:development:server_logger' => 'Sortie du journal du serveur',
    'settings:activitypub:development:server_logger:help' => 'Par défaut, le pilote est Monolog\\Logger. Parfois, à des fins de test, il peut être approprié d\'activer la sortie du journal.',
    'settings:activitypub:development:log_general_inbox_error' => 'Journaliser les erreurs de requêtes générales',
    'settings:activitypub:development:log_general_inbox_error:help' => 'Journalise l\'erreur lorsque quelque chose va complètement mal dans la boîte de réception, les demandes d\'interaction.',
    'settings:activitypub:development:log_error_signature' => 'Journaliser l\'erreur de vérification de signature',
    'settings:activitypub:development:log_error_signature:help' => 'Journalise l\'erreur lorsque la signature ne peut pas être vérifiée pour les requêtes entrantes.',
    'settings:activitypub:development:log_activity_error' => 'Journaliser l\'erreur d\'activité',
    'settings:activitypub:development:log_activity_error:help' => 'Journalise les erreurs liées à l\'activité ActivityPub.',

    // SERVICES
    'activitypub:keys:generate:entity:error' => 'Erreur lors de la création des clés : cela peut être dû à un problème de permissions de fichier ou de répertoire. Vérifiez les journaux ou demandez à un administrateur.',
    'activitypub:keys:generate:error' => 'Erreur lors de la génération des clés : %s',
    'activitypub:keys:generate:move:error' => "Le fichier spécifié '%s' n\'a pas pu être déplacé vers '%s'.",
    'activitypub:keys:generate:copy:error' => "Le fichier source '%s' n\'a pas pu être supprimé après copie vers '%s'.",
    'activitypub:keys:signature:create:error' => 'Erreur lors de la création de la signature : %s',
    'activitypub:keys:signature:verify:error' => 'Exception lors de la vérification de la signature : %s',
    'activitypub:process:collection:error' => 'ProcessCollectionService - tableau attendu, $item reçu',

    // USERS
    'settings:activitypub:user:enable_activitypub' => 'Activer ActivityPub',
    'settings:activitypub:user:enable_activitypub:help' => 'Vous pourrez suivre du contenu sur Mastodon et d\'autres plateformes fédérées qui supportent <a href="https://activitypub.rocks/">ActivityPub</a>.',
    'settings:activitypub:user:enable_discoverable' => 'Mettre en avant le profil et les publications dans les algorithmes de découverte',
    'settings:activitypub:user:enable_discoverable:help' => 'Vos publications et votre profil publics peuvent être mis en avant ou recommandés sur des plateformes fédérées, et votre profil peut être suggéré à d\'autres utilisateurs.',
    'settings:activitypub:user:domains' => 'Contrôler les domaines',
    'settings:activitypub:user:domains:help' => '<p>Les domaines en liste blanche ont la priorité: si les deux champs sont remplis, la liste blanche sera privilégiée mais les domaines bloqués seront ignorés.</p>
<div>Les paramètres globaux ont priorité sur les paramètres utilisateur: </div>
<div>- si un domaine est bloqué globalement, votre liste blanche avec ce domaine sera ignorée; </div>
- si un domaine est autorisé globalement, votre liste noire avec ce domaine sera ignorée.',
    'settings:activitypub:user:whitelisted_domains' => 'Domaines whitelistés',
    'settings:activitypub:user:whitelisted_domains:help' => 'Autoriser les domaines à envoyer des requêtes à votre boîte de réception. Saisissez les domaines un par ligne. <div>%s</div>',
    'settings:activitypub:user:blocked_domains' => 'Domaines bloqués',
    'settings:activitypub:user:blocked_domains:help' => 'Bloquer les domaines pour l\'envoi de requêtes à votre boîte de réception. Saisissez les domaines un par ligne. <div>%s</div>',
    'activitypub:global_whitelisted_domains' => 'Domaines whitelistés globalement',
    'activitypub:global_blocked_domains' => 'Domaines bloqués globalement',

    'activitypub:user:is_actor:header' => 'Votre identifiant Fediverse pour cette application est <strong>%s</strong>. Essayez de saisir <em>%s</em> dans la recherche de Mastodon ou d\'autres plateformes fédérées.',
    'activitypub:user:disable' => 'ActivityPub n\'est pas activé pour votre compte. <a href="%s">Activer ActivityPub</a>',
    'activitypub:user' => 'ActivityPub',
    'activitypub:user:settings' => 'Outil ActivityPub',

    'activitypub:user:follow' => 'Suivre',
    'activitypub:user:follow:title' => 'Suivi ActivityPub @%s',
    'activitypub:user:follow:label' => 'Identifiant',
    'activitypub:user:follow:help' => 'Vous pouvez suivre un utilisateur de Mastodon ou de toute autre application similaire qui utilise ActivityPub. Recherchez le profil (%s) depuis votre instance, ou saisissez votre nom d\'utilisateur ici et cliquez sur le bouton suivre.',
    'activitypub:user:follow:submit' => 'Poursuivre le suivi',
    'activitypub:user:follow:endpoint' => 'Point de terminaison - %s',
    'activitypub:user:follow:fail' => 'Impossible de trouver votre point de terminaison d\'abonnement.',
    'activitypub:user:follow:error:handle' => 'Votre nom d\'utilisateur est requis',
    'activitypub:user:follow:error:local_actor' => 'Acteur local non trouvé',
    'activitypub:user:follow:error:object' => 'Acteur local ou objet non trouvé',
    'activitypub:user:follow:error:endpoint' => 'Erreur lors de la récupération du point de terminaison d\'abonnement : %s',
    'activitypub:user:follow:error:domain' => 'L\'instance distante est bloquée',

    'activitypub:user:unfollow' => 'Ne plus suivre',
    'activitypub:user:pending' => 'En attente',

    'activitypub:follow:subject' => 'Nouvel abonné',
    'activitypub:follow:body' => "%s vous suit sur %s

Pour voir l'abonné, appuyez ici :
%s",

    'activitypub:user:remove:remote_friend:failure' => 'Erreur lors de la suppression de la relation remote_friend avec l\'utilisateur local %s',

    // GROUPS
    'groups:tool:activitypub' => 'Activer ActivityPub',
    'groups:tool:activitypub:description' => 'Autoriser ActivityPub à se connecter et interagir avec ce groupe.',

    'groups:tool:activitypub:settings:enable_activitypub' => 'Activer ActivityPub',
    'groups:tool:activitypub:settings:enable_activitypub:help' => 'Vous pourrez suivre du contenu sur Mastodon et d\'autres plateformes fédérées qui supportent <a href="https://activitypub.rocks/">ActivityPub</a>.',
    'groups:tool:activitypub:settings:enable_discoverable' => 'Mettre en avant le profil et les publications dans les algorithmes de découverte',
    'groups:tool:activitypub:settings:enable_discoverable:help' => 'Les publications publiques et le profil du groupe peuvent être mis en avant ou recommandés sur des plateformes fédérées, et le profil du groupe peut être suggéré à d\'autres groupes et utilisateurs.',

    'groups:tool:activitypub:settings:domains' => 'Contrôler les domaines',
    'groups:tool:activitypub:settings:domains:help' => '<p>Les domaines en liste blanche ont la priorité: si les deux champs sont remplis, la liste blanche sera privilégiée mais les domaines bloqués seront ignorés.</p>
<div>Les paramètres globaux ont priorité sur les paramètres de groupe: </div>
<div>- si un domaine est bloqué globalement, votre liste blanche avec ce domaine sera ignorée;</div>
- si un domaine est autorisé globalement, votre liste noire avec ce domaine sera ignorée.',
    'groups:tool:activitypub:settings:whitelisted_domains' => 'Domaines whitelistés',
    'groups:tool:activitypub:settings:whitelisted_domains:help' => 'Autoriser les domaines à envoyer des requêtes à votre boîte de réception. Saisissez les domaines un par ligne. <div>%s</div>',

    'groups:tool:activitypub:settings:blocked_domains' => 'Domaines bloqués',
    'groups:tool:activitypub:settings:blocked_domains:help' => 'Bloquer les domaines pour l\'envoi de requêtes à votre boîte de réception. Saisissez les domaines un par ligne. <div>%s</div>',

    'activitypub:group:settings' => 'Outil ActivityPub',
    'activitypub:group:settings:group' => 'Outil ActivityPub du groupe "%s"',
    'activitypub:group:settings:save' => 'Paramètres du groupe enregistrés.',
    'activitypub:group:settings:error' => 'Erreur d\'enregistrement.',
    'activitypub:group:disable' => 'Outil ActivityPub désactivé. Activez l\'outil dans <a href="%s">les paramètres du groupe</a>',

    'activitypub:group:join' => 'Rejoindre le groupe',
    'activitypub:group:pending' => 'En attente',
    'activitypub:group:join:title' => 'Rejoindre le groupe "%s"',
    'activitypub:group:join:label' => 'Identifiant',
    'activitypub:group:join:help' => 'Vous pouvez rejoindre un groupe depuis Mastodon ou toute autre application similaire qui utilise ActivityPub. Recherchez le profil du groupe (%s) depuis votre instance, ou saisissez votre nom d\'utilisateur ici et cliquez sur le bouton Rejoindre.',
    'activitypub:group:join:submit' => 'Poursuivre la demande',
    'activitypub:group:join:endpoint' => 'Point de terminaison - %s',
    'activitypub:group:join:fail' => 'Impossible de trouver votre point de terminaison d\'abonnement.',
    'activitypub:group:join:error:handle' => 'Votre nom d\'utilisateur est requis',
    'activitypub:group:join:error:local_actor' => 'Acteur local non trouvé',
    'activitypub:group:join:error:endpoint' => 'Erreur lors de la récupération du point de terminaison d\'abonnement : %s',
    'activitypub:group:join:error:object' => 'Acteur local ou objet non trouvé',
    'activitypub:group:join:error:domain' => 'L\'instance distante est bloquée',

    'activitypub:group:join:subject' => 'Nouveau membre du groupe',
    'activitypub:group:join:body' => "%s sur %s a rejoint le groupe %s

Pour voir le membre du groupe, appuyez ici :
%s",

    'activitypub:group:request:subject' => 'Nouvelle demande de rejoindre le groupe',
    'activitypub:group:request:body' => "%s sur %s a demandé à rejoindre le groupe %s

Pour voir le profil, appuyez ici :
%s",

    'activitypub:group:remove:remote_member:failure' => 'Erreur lors de la suppression de la relation remote_member avec le groupe local %s',

    // INBOX
    'activitypub:inbox:signature:exception' => 'Exception de signature/abonnement de la boîte de réception : %s',
    'activitypub:inbox:unsaved' => 'Certaines activités ne sont pas enregistrées - Charge utile : %s',
    'activitypub:inbox:update:error' => 'Erreur lors de la mise à jour de l\'activité existante : %s',
    'activitypub:inbox:general:error' => 'Erreur générale de la boîte de réception : %s - %s',
    'activitypub:inbox:general:exception' => 'Exception générale de la boîte de réception dans %s ligne %s pour %s : %s',
    'activitypub:inbox:general:payload' => 'Charge utile de la boîte de réception : %s',
    'activitypub:inbox:general:blocked' => 'Bloqué dans la boîte de réception : %s',
    'activitypub:inbox:general:payload:empty' => 'La charge utile doit être fournie. JSON : %s',
    'activitypub:inbox:general:payload:wrong_type' => 'Type d\'activité incorrect dans la charge utile. Doit être : %s Retour : %s',
    'activitypub:inbox:general:payload:empty:actor' => 'Aucun acteur ou id dans la charge utile : %s',

    'activitypub:inbox:post_save:accept:error' => 'Erreur lors de l\'enregistrement de l\'activité Accept pour cette activité : %s',
    'activitypub:inbox:post_save:move:error' => 'Erreur lors de l\'enregistrement de l\'activité Move pour cette activité : %s',

    // OUTBOX
    'activitypub:outbox:follow:success' => 'La demande de suivi a été envoyée',
    'activitypub:outbox:follow:error' => 'Erreur lors de l\'enregistrement de l\'activité Follow lors de la création de la relation d\'amitié : Utilisateur local - %s, Utilisateur fédéré - %s',
    'activitypub:outbox:join:success' => 'La demande de rejoindre a été envoyée',
    'activitypub:outbox:join:error' => 'Erreur lors de l\'enregistrement de l\'activité Join lors de la création de l\'adhésion : Utilisateur local - %s, Groupe fédéré - %s',
    'activitypub:outbox:undo:error' => 'Erreur lors de l\'enregistrement de l\'activité Undo lors de la suppression de la relation d\'amitié : Utilisateur local - %s, Utilisateur fédéré - %s',
    'activitypub:outbox:post_proccess:announce:error' => 'Erreur lors du post-traitement de l\'activité Announce pour cette activité : %s',
    'activitypub:outbox:import_feed:created' => '%s FederatedObject ont été créés depuis l\'URL : %s',
    'activitypub:outbox:import_feed:error:outbox_url' => 'ActivityPub n\'a pas pu trouver la page de boîte d\'envoi. URL : %s',
    'activitypub:outbox:import_feed:error:first_page' => 'ActivityPub n\'a pas pu trouver la première page de boîte d\'envoi. URL : %s',

    // ACTIVITY
    'item:object:activitypub_activity' => 'Activité ActivityPub',
    'collection:object:activitypub_activity' => 'Activités ActivityPub',
    'activitypub_activity:none' => 'Aucune activité ActivityPub trouvée.',
    'activitypub_activity:count' => 'Éléments dans la file d\'attente : %s',

    'activitypub:activitypub_activity' => 'Activité ActivityPub %s',
    'activitypub:activitypub_activity:save:error' => 'Impossible d\'enregistrer l\'activité ActivityPub sur %s',

    'activitypub:activitypub_activity:edit' => 'Modifier l\'activité',
    'activitypub:activitypub_activity:edit:success' => 'Activité ActivityPub enregistrée.',
    'activitypub:activitypub_activity:edit:error' => 'Impossible d\'enregistrer l\'activité ActivityPub.',

    'activitypub:reply:by' => 'Réponse de %s',
    'activitypub:reply:on' => 'Réponse sur %s',
    'activitypub:reply:on:this' => 'Ceci est une réponse sur %s',

    'activitypub:interactions:error' => 'Impossible de trouver votre point de terminaison d\'abonnement.',
    'activitypub:interactions:no_object' => 'Impossible de trouver l\'objet.',
    'activitypub:interactions:no_valid' => 'L\'identifiant de l\'acteur n\'est pas valide.',
    'activitypub:interactions:domain' => 'L\'instance distante est bloquée.',
    'activitypub:interactions:no_type' => 'Impossible de trouver le type d\'objet.',
    'activitypub:interactions:activity' => 'Impossible d\'enregistrer l\'activité ActivityPub. Veuillez réessayer.',
    'activitypub:interactions:success' => 'Vous avez envoyé avec succès une demande à %s. Veuillez attendre une réponse. Vous serez notifié de celle-ci.',

    'activitypub:resolve:service:domain_blocked' => 'Le domaine %s est bloqué globalement.',
    'activitypub:resolve:service:invalid_url' => 'L\'URL %s n\'est pas valide.',
    'activitypub:resolve:service:bad_response' => 'Mauvaise réponse de l\'URL %s',

    'activitypub:private:subject' => 'Nouvelle mention privée depuis le Fediverse',
    'activitypub:private:body' => "%s a écrit :

%s

<p>%s</p>

Pour voir l'original, appuyez ici :
%s",

    'activitypub:attachment' => 'Pièce jointe',

    'activitypub:events:activity:delete:error' => 'Erreur lors de la création de l\'activité Delete de la boîte d\'envoi pour ce GUID : %s',

    // Collections
    'item:user:federated' => 'Utilisateur distant',
    'collection:user:federated' => 'Utilisateurs distants',

    'item:group:federated' => 'Groupe distant',
    'collection:group:federated' => 'Groupes distants',

    'item:object:federated' => 'Objet distant',
    'collection:object:federated' => 'Objets distants',

    'edit:user:federated' => 'Modifier le profil',

    'activitypub:post:federated' => 'Publication de %s',
    'activitypub:post:federated:on' => 'sur %s',

    'activitypub:object:save:error' => 'Erreur lors de l\'enregistrement de l\'objet sur celui-ci : %s',

    'activitypub:search' => 'Recherche dans le Fediverse',
    'activitypub:search:label' => 'Rechercher ou coller une URL',
    'activitypub:search:help' => 'Rechercher des activités et acteurs distants. 
La recherche ActivityPub recherche des utilisateurs distants sous la forme @name@example.com, name@example.com ou https://example.com/path_to/user.
Elle recherche également des activités distantes en indiquant l\'URL d\'identification.',
    'activitypub:search:no_results' => 'Aucun résultat.',
    'activitypub:search:error:query' => 'Veuillez fournir une requête de recherche valide',
    'process:searching' => 'Recherche',
    'activitypub:search:remote_url' => 'Voir sur l\'URL distante',

    // river
    'river:object:federated:create' => '%s a publié un %s',
    'river:object:federated:comment' => '%s a commenté %s',

    //members
    'collection:user:user:local' => 'Local',
    'members:title:local' => 'Membres locaux',
    'collection:user:user:remote' => 'Distant',
    'members:title:remote' => 'Membres distants',
];