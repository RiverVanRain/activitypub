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
    'activitypub:webfinger:resource:empty' => 'Recurso no válido',
    'activitypub:webfinger:resource:no_match' => "El host solicitado - %s no coincide con el host real - %s",
    'activitypub:webfinger:resource:no_user' => 'Acceso denegado para la cuenta solicitada',

    // GENERAL
    'admin:activitypub' => 'ActivityPub',
    'settings:activitypub' => 'ActivityPub',

    'admin:activitypub:settings' => 'Configuración básica',
    'settings:activitypub:settings' => 'Configuración básica',

    'settings:activitypub:permissions' => 'Permisos',
    'settings:activitypub:permissions:enable_activitypub' => 'Permitir a los usuarios habilitar ActivityPub para su cuenta',
    'settings:activitypub:permissions:enable_group' => 'Habilitar ActivityPub para Grupos',
    'settings:activitypub:permissions:resolve_remote' => 'Permitir a los usuarios resolver actividades y actores remotos',
    'settings:activitypub:permissions:resolve_remote:help' => 'Si no está habilitado, la búsqueda remota en el formulario de búsqueda no será posible.',
    'admin:activitypub:types' => 'Tipos',
    'settings:activitypub:types:core' => 'Tipos principales',
    'settings:activitypub:types:dynamic' => 'Tipos dinámicos',
    'settings:activitypub:types:select' => '- Seleccionar -',

    'activitypub:object:aptype' => 'Objeto ActivityPub: %s',

    'settings:activitypub:types:dynamic:subtype' => 'Objeto Elgg',
    'settings:activitypub:types:dynamic:aptype' => 'Objeto ActivityPub',

    'admin:activitypub:activities' => 'Actividades',
    'activitypub:activities:guid' => 'GUID',
    'activitypub:activities:created' => 'Creado',
    'activitypub:activities:collection' => 'Colección',
    'activitypub:activities:activity_type' => 'Tipo',
    'activitypub:activities:actor' => 'Actor',
    'activitypub:activities:activity_object' => 'Objeto',
    'activitypub:activities:queued' => 'En cola',
    'activitypub:activities:processed' => 'Procesado',
    'activitypub:activities:status' => 'Estado',
    'activitypub:activities:actions' => 'Acciones',

    'activitypub:activities:published' => 'Publicado',
    'activitypub:activities:unpublished' => 'No publicado',
    'activitypub:activities:none' => 'No se encontraron actividades ActivityPub',
    'activitypub:activities:friendlytime' => 'd/m/Y - H:i',

    'settings:activitypub:global' => 'Controlar dominios',
    'settings:activitypub:global:help' => 'Los dominios en la lista blanca tienen prioridad: 
	<div>- si ambos campos están llenos, se preferirá la lista blanca pero los bloqueados se ignorarán;</div>
- si solo se llena la lista blanca, solo se permitirán los dominios de esta lista globalmente.',
    'settings:activitypub:global:whitelisted_domains' => 'Dominios en lista blanca globalmente',
    'settings:activitypub:global:whitelisted_domains:help' => 'Permitir que los dominios envíen solicitudes a tu aplicación. Ingresa los dominios uno por línea.',
    'settings:activitypub:global:blocked_domains' => 'Dominios bloqueados globalmente',
    'settings:activitypub:global:blocked_domains:help' => 'Bloquear dominios para enviar solicitudes a tu aplicación. Ingresa los dominios uno por línea.',

    'settings:activitypub:content' => 'Contenido',
    'settings:activitypub:content:remote_user_searchable' => 'Usuarios remotos buscables',
    'settings:activitypub:content:remote_user_searchable:help' => 'Si está habilitado, los usuarios locales pueden buscar usuarios remotos en la aplicación Elgg.',
    'settings:activitypub:content:remote_group_searchable' => 'Grupos remotos buscables',
    'settings:activitypub:content:remote_group_searchable:help' => 'Si está habilitado, los usuarios locales pueden buscar grupos remotos en la aplicación Elgg.',
    'settings:activitypub:content:remote_object_searchable' => 'Objetos remotos buscables',
    'settings:activitypub:content:remote_object_searchable:help' => 'Si está habilitado, los usuarios locales pueden buscar objetos remotos en la aplicación Elgg.',
    'settings:activitypub:content:objects_slugs' => 'Agregar slugs de URL de objetos',
    'settings:activitypub:content:objects_slugs:help' => 'Para las actividades, verificaremos la presencia de nombres de subtipos en los enlaces. Por lo general, este nombre es equivalente al subtipo, por ejemplo, en "domain.com/blog/view/123/title-of-the-post/", "blog" significa el subtipo "blog". Pero a veces los enlaces pueden tener otros nombres, por ejemplo en "domain.com/stories/view/123/title-of-the-post/" "stories" no es equivalente al subtipo "story". En estos casos, especifica esos slugs de URL aquí. Separa las palabras con comas.',

    'settings:activitypub:outbox' => 'Bandeja de salida',
    'settings:activitypub:outbox:process_outbox_handler' => 'Enviar actividades',
    'settings:activitypub:outbox:process_outbox_handler:help' => 'Las actividades en la Bandeja de salida no se envían inmediatamente, sino que se preparan y almacenan en una cola.',
    'settings:activitypub:outbox:remove_outbox_activities' => 'Eliminar actividades no publicadas',
    'settings:activitypub:outbox:remove_outbox_activities:help' => 'Elimina las actividades en cola, no procesadas y no publicadas en la Bandeja de salida después de un día cuando algo sale mal con ellas. Déjalo deshabilitado para mantenerlas todas.',

    'settings:activitypub:inbox' => 'Bandeja de entrada',
    'settings:activitypub:inbox:process_inbox_handler' => 'Procesar entrada',
    'settings:activitypub:inbox:process_inbox_handler:help' => 'Las actividades en la Bandeja de entrada que necesitan ser procesadas (por ejemplo, Create, con o sin respuesta) no se procesan inmediatamente, sino que se almacenan en una cola.',
    'settings:activitypub:inbox:remove_inbox_activities' => 'Eliminar actividades no publicadas',
    'settings:activitypub:inbox:remove_inbox_activities:help' => 'Elimina las actividades en cola, no procesadas y no publicadas en la Bandeja de entrada después de un día cuando algo sale mal con ellas. Déjalo deshabilitado para mantenerlas todas.',
    'settings:activitypub:inbox:import_inbox' => 'Intervalo para importar bandejas de entrada',
    'settings:activitypub:inbox:import_inbox:help' => "<div>Si tu bandeja de entrada no recibe actividad del usuario remoto, puedes importarla forzosamente. Establece el intervalo en el que el cron revisará todas las bandejas de salida de todos los usuarios remotos que siguen a tus usuarios locales. Por defecto, la importación está desactivada.</div>
Nota: Esto puede aumentar la carga en tu servidor.",

    'settings:activitypub:server' => 'Servidor',
    'settings:activitypub:server:instance' => 'Parámetros de instancia',
    'settings:activitypub:server:instance:host' => 'host',
    'settings:activitypub:server:instance:host:help' => 'El nombre de host predeterminado es localhost. Si quieres ser accesible desde una red, puedes pasar un nombre de host personalizado.',
    'settings:activitypub:server:instance:port' => 'puerto',
    'settings:activitypub:server:instance:port:help' => 'El puerto predeterminado es 443. Si quieres personalizarlo, puedes pasar un parámetro de puerto.',
    'settings:activitypub:server:instance:types' => 'tipos',
    'settings:activitypub:server:instance:types:help' => "Esta opción le indica a la instancia qué comportamiento aplicar cuando se encuentra una propiedad desconocida o un tipo indefinido. 
<div>Por defecto, una instancia está configurada en modo 'estricto'.</div>
<div>Cuando se encuentra un tipo no estándar, si no está definido como un dialecto, lanza una excepción.</div>
<div>Esto puede ser bloqueante si trabajas con muchos tipos de federaciones.</div>
<div>Por lo tanto, puedes configurar tu instancia con un requisito menos estricto de dos maneras:</div>
<div>- ignore : los tipos y propiedades no estándar son ignorados</div>
- include: los tipos y propiedades no estándar se definen y crean sobre la marcha.
",
    'settings:activitypub:server:instance:types:strict' => 'estricto',
    'settings:activitypub:server:instance:types:ignore' => 'ignorar',
    'settings:activitypub:server:instance:types:include' => 'incluir',
    'settings:activitypub:server:http' => 'Parámetros HTTP',
    'settings:activitypub:server:http:timeout' => 'tiempo de espera (en segundos)',
    'settings:activitypub:server:http:timeout:help' => 'El tiempo de espera predeterminado para las solicitudes HTTP es de 10 segundos.',
    'settings:activitypub:server:http:retries' => 'reintentos',
    'settings:activitypub:server:http:sleep' => 'sueño (en segundos)',
    'settings:activitypub:server:http:sleep:help' => "Otros servidores federados podrían tener algunos problemas y responder con errores HTTP (5xx).
<div>La instancia del servidor puede intentar contactar a otra instancia. </div>
<div>Por defecto, hará 2 intentos más ('reintentos') con 5 segundos entre ('sueño') cada uno antes de fallar.</div>
Configurar en 0 haría que nunca reintente transmitir su mensaje.",
    'settings:activitypub:server:cache' => 'Parámetros de caché',
    'settings:activitypub:server:cache:enable' => 'Habilitar caché',
    'settings:activitypub:server:cache:enable:help' => "El tipo de caché predeterminado es 'sistema de archivos'. La caché está activada por defecto.
<div>Puedes deshabilitar el almacenamiento en caché de objetos con el parámetro 'enabled'.</div>",
    'settings:activitypub:server:cache:ttl' => 'ttl (en segundos)',
    'settings:activitypub:server:cache:ttl:help' => "El Time To Live (TTL) de un elemento es la cantidad de tiempo en segundos entre cuando ese elemento se almacena y cuando se considera obsoleto.
<div>El valor predeterminado es 3600.</div>",

    'settings:activitypub:development' => 'Desarrollo',
	'settings:activitypub:development:help' => 'Los registros se guardan en '. elgg_get_data_path() . 'activitypub/logs/',
    'settings:activitypub:development:server_logger' => 'Salida del registro del servidor',
    'settings:activitypub:development:server_logger:help' => 'Por defecto, el controlador es Monolog\\Logger. A veces, con fines de prueba, puede ser adecuado habilitar la salida del registro.',
    'settings:activitypub:development:log_general_inbox_error' => 'Registrar errores generales de solicitud',
    'settings:activitypub:development:log_general_inbox_error:help' => 'Registra el error cuando algo sale completamente mal en la bandeja de entrada, solicitudes de interacción.',
    'settings:activitypub:development:log_error_signature' => 'Registrar error de verificación de firma',
    'settings:activitypub:development:log_error_signature:help' => 'Registra el error cuando la firma no puede ser verificada para solicitudes entrantes.',
    'settings:activitypub:development:log_activity_error' => 'Registrar error de actividad',
    'settings:activitypub:development:log_activity_error:help' => 'Registra errores relacionados con la actividad ActivityPub.',

    // SERVICES
    'activitypub:keys:generate:entity:error' => 'Error al crear claves: esto puede ser causado por un problema con los permisos de archivo o directorio. Revisa los registros o pregunta a un administrador.',
    'activitypub:keys:generate:error' => 'Error generando claves: %s',
    'activitypub:keys:generate:move:error' => "El archivo especificado '%s' no se pudo mover a '%s'.",
    'activitypub:keys:generate:copy:error' => "El archivo fuente '%s' no se pudo desvincular después de copiarlo a '%s'.",
    'activitypub:keys:signature:create:error' => 'Error creando la firma: %s',
    'activitypub:keys:signature:verify:error' => 'Excepción al verificar la firma: %s',
    'activitypub:process:collection:error' => 'ProcessCollectionService - se esperaba un array, se obtuvo $item',

    // USERS
    'settings:activitypub:user:enable_activitypub' => 'Habilitar ActivityPub',
    'settings:activitypub:user:enable_activitypub:help' => 'Podrás seguir contenido en Mastodon y otras plataformas federadas que apoyan <a href="https://activitypub.rocks/">ActivityPub</a>.',
    'settings:activitypub:user:enable_discoverable' => 'Mostrar perfil y publicaciones en algoritmos de descubrimiento',
    'settings:activitypub:user:enable_discoverable:help' => 'Tus publicaciones públicas y perfil pueden ser destacados o recomendados en plataformas federadas y tu perfil puede ser sugerido a otros usuarios.',
    'settings:activitypub:user:domains' => 'Controlar dominios',
    'settings:activitypub:user:domains:help' => '<p>Los dominios en la lista blanca tienen prioridad: si ambos campos están llenos, se preferirá la lista blanca pero los bloqueados se ignorarán.</p>
<div>Los ajustes globales tienen prioridad sobre los ajustes del usuario: </div>
<div>- si un dominio está bloqueado globalmente, tu lista blanca con este dominio se ignorará; </div>
- si un dominio está permitido globalmente, tu lista negra con este dominio se ignorará.',
    'settings:activitypub:user:whitelisted_domains' => 'Dominios en lista blanca',
    'settings:activitypub:user:whitelisted_domains:help' => 'Permitir que los dominios envíen solicitudes a tu Bandeja de entrada. Ingresa los dominios uno por línea. <div>%s</div>',
    'settings:activitypub:user:blocked_domains' => 'Dominios bloqueados',
    'settings:activitypub:user:blocked_domains:help' => 'Bloquear dominios para enviar solicitudes a tu Bandeja de entrada. Ingresa los dominios uno por línea. <div>%s</div>',
    'activitypub:global_whitelisted_domains' => 'Dominios en lista blanca globalmente',
    'activitypub:global_blocked_domains' => 'Dominios bloqueados globalmente',

    'activitypub:user:is_actor:header' => 'Tu identificador de Fediverse para esta aplicación es <strong>%s</strong>. Intenta ingresar <em>%s</em> en la búsqueda de Mastodon u otras plataformas federadas.',
    'activitypub:user:disable' => 'ActivityPub no está habilitado para tu cuenta. <a href="%s">Habilitar ActivityPub</a>',
    'activitypub:user' => 'ActivityPub',
    'activitypub:user:settings' => 'Herramienta ActivityPub',

    'activitypub:user:follow' => 'Seguir',
    'activitypub:user:follow:title' => 'Seguir ActivityPub @%s',
    'activitypub:user:follow:label' => 'Manejo',
    'activitypub:user:follow:help' => 'Puedes seguir a un usuario de Mastodon o cualquier otra aplicación similar que use ActivityPub. Busca el perfil (%s) desde tu instancia, o ingresa tu nombre de usuario aquí y presiona el botón Seguir.',
    'activitypub:user:follow:submit' => 'Proceder a seguir',
    'activitypub:user:follow:endpoint' => 'Endpoint - %s',
    'activitypub:user:follow:fail' => 'No se pudo encontrar tu endpoint de suscripción.',
    'activitypub:user:follow:error:handle' => 'Tu nombre de usuario es requerido',
    'activitypub:user:follow:error:local_actor' => 'Actor local no encontrado',
    'activitypub:user:follow:error:object' => 'Actor local u objeto no encontrado',
    'activitypub:user:follow:error:endpoint' => 'Error al obtener el endpoint de suscripción: %s',
    'activitypub:user:follow:error:domain' => 'La instancia remota está bloqueada',

    'activitypub:user:unfollow' => 'Dejar de seguir',
    'activitypub:user:pending' => 'Pendiente',

    'activitypub:follow:subject' => 'Nuevo seguidor',
    'activitypub:follow:body' => "%s te siguió en %s

Para ver al seguidor, toca aquí:
%s",

    'activitypub:user:remove:remote_friend:failure' => 'Error al eliminar la relación remote_friend con el usuario local %s',

    // GROUPS
    'groups:tool:activitypub' => 'Habilitar ActivityPub',
    'groups:tool:activitypub:description' => 'Permitir que ActivityPub se conecte e interactúe con este grupo.',

    'groups:tool:activitypub:settings:enable_activitypub' => 'Habilitar ActivityPub',
    'groups:tool:activitypub:settings:enable_activitypub:help' => 'Podrás seguir contenido en Mastodon y otras plataformas federadas que apoyan <a href="https://activitypub.rocks/">ActivityPub</a>.',
    'groups:tool:activitypub:settings:enable_discoverable' => 'Mostrar perfil y publicaciones en algoritmos de descubrimiento',
    'groups:tool:activitypub:settings:enable_discoverable:help' => 'Las publicaciones públicas y el perfil del grupo pueden ser destacados o recomendados en plataformas federadas y el perfil del grupo puede ser sugerido a otros grupos y usuarios.',

    'groups:tool:activitypub:settings:domains' => 'Controlar dominios',
    'groups:tool:activitypub:settings:domains:help' => '<p>Los dominios en la lista blanca tienen prioridad: si ambos campos están llenos, se preferirá la lista blanca pero los bloqueados se ignorarán.</p>
<div>Los ajustes globales tienen prioridad sobre los ajustes del grupo: </div>
<div>- si un dominio está bloqueado globalmente, tu lista blanca con este dominio se ignorará;</div>
- si un dominio está permitido globalmente, tu lista negra con este dominio se ignorará.',
    'groups:tool:activitypub:settings:whitelisted_domains' => 'Dominios en lista blanca',
    'groups:tool:activitypub:settings:whitelisted_domains:help' => 'Permitir que los dominios envíen solicitudes a tu Bandeja de entrada. Ingresa los dominios uno por línea. <div>%s</div>',

    'groups:tool:activitypub:settings:blocked_domains' => 'Dominios bloqueados',
    'groups:tool:activitypub:settings:blocked_domains:help' => 'Bloquear dominios para enviar solicitudes a tu Bandeja de entrada. Ingresa los dominios uno por línea. <div>%s</div>',

    'activitypub:group:settings' => 'Herramienta ActivityPub',
    'activitypub:group:settings:group' => 'Herramienta ActivityPub del grupo "%s"',
    'activitypub:group:settings:save' => 'Configuración del grupo guardada.',
    'activitypub:group:settings:error' => 'Error al guardar.',
    'activitypub:group:disable' => 'Herramienta ActivityPub deshabilitada. Habilita la herramienta en <a href="%s">Configuración del grupo</a>',

    'activitypub:group:join' => 'Unirse al grupo',
    'activitypub:group:pending' => 'Pendiente',
    'activitypub:group:join:title' => 'Unirse al grupo "%s"',
    'activitypub:group:join:label' => 'Manejo',
    'activitypub:group:join:help' => 'Puedes unirte a un grupo desde Mastodon o cualquier otra aplicación similar que use ActivityPub. Busca el perfil del grupo (%s) desde tu instancia, o ingresa tu nombre de usuario aquí y presiona el botón Unirse.',
    'activitypub:group:join:submit' => 'Proceder a unirse',
    'activitypub:group:join:endpoint' => 'Endpoint - %s',
    'activitypub:group:join:fail' => 'No se pudo encontrar tu endpoint de suscripción.',
    'activitypub:group:join:error:handle' => 'Tu nombre de usuario es requerido',
    'activitypub:group:join:error:local_actor' => 'Actor local no encontrado',
    'activitypub:group:join:error:endpoint' => 'Error al obtener el endpoint de suscripción: %s',
    'activitypub:group:join:error:object' => 'Actor local u objeto no encontrado',
    'activitypub:group:join:error:domain' => 'La instancia remota está bloqueada',

    'activitypub:group:join:subject' => 'Nuevo miembro del grupo',
    'activitypub:group:join:body' => "%s en %s se unió al grupo %s

Para ver al miembro del grupo, toca aquí:
%s",

    'activitypub:group:request:subject' => 'Nueva solicitud para unirse al grupo',
    'activitypub:group:request:body' => "%s en %s ha solicitado unirse al grupo %s

Para ver el perfil, toca aquí:
%s",

    'activitypub:group:remove:remote_member:failure' => 'Error al eliminar la relación remote_member con el grupo local %s',

    // INBOX
    'activitypub:inbox:signature:exception' => 'Excepción de firma/seguidor de la Bandeja de entrada: %s',
    'activitypub:inbox:unsaved' => 'Algunas actividades no se guardaron - Carga: %s',
    'activitypub:inbox:update:error' => 'Error al actualizar la actividad existente: %s',
    'activitypub:inbox:general:error' => 'Error general de la Bandeja de entrada: %s - %s',
    'activitypub:inbox:general:exception' => 'Excepción general de la Bandeja de entrada en %s línea %s para %s: %s',
    'activitypub:inbox:general:payload' => 'Carga de la Bandeja de entrada: %s',
    'activitypub:inbox:general:blocked' => 'Bloqueado en la Bandeja de entrada: %s',
    'activitypub:inbox:general:payload:empty' => 'La carga debe ser proporcionada. JSON: %s',
    'activitypub:inbox:general:payload:wrong_type' => 'Tipo de actividad incorrecto en la carga. Debe ser: %s Retorno: %s',
    'activitypub:inbox:general:payload:empty:actor' => 'No hay actor o id en la carga: %s',

    'activitypub:inbox:post_save:accept:error' => 'Error al guardar la actividad Accept en esta actividad: %s',
    'activitypub:inbox:post_save:move:error' => 'Error al guardar la actividad Move en esta actividad: %s',

    // OUTBOX
    'activitypub:outbox:follow:success' => 'Solicitud de seguimiento enviada',
    'activitypub:outbox:follow:error' => 'Error al guardar la actividad Follow al crear la relación de amistad: Usuario local - %s, Usuario federado - %s',
    'activitypub:outbox:join:success' => 'Solicitud de unirse enviada',
    'activitypub:outbox:join:error' => 'Error al guardar la actividad Join al crear la membresía: Usuario local - %s, Grupo federado - %s',
    'activitypub:outbox:undo:error' => 'Error al guardar la actividad Undo al eliminar la relación de amistad: Usuario local - %s, Usuario federado - %s',
    'activitypub:outbox:post_proccess:announce:error' => 'Error al procesar la actividad Announce en esta actividad: %s',
    'activitypub:outbox:import_feed:created' => '%s FederatedObject se han creado desde URL: %s',
    'activitypub:outbox:import_feed:error:outbox_url' => 'ActivityPub no pudo encontrar la página de Bandeja de salida. URL: %s',
    'activitypub:outbox:import_feed:error:first_page' => 'ActivityPub no pudo encontrar la primera página de Bandeja de salida. URL: %s',

    // ACTIVITY
    'item:object:activitypub_activity' => 'Actividad ActivityPub',
    'collection:object:activitypub_activity' => 'Actividades ActivityPub',
    'activitypub_activity:none' => 'No se encontraron actividades ActivityPub.',
    'activitypub_activity:count' => 'Elementos en cola: %s',

    'activitypub:activitypub_activity' => 'Actividad ActivityPub %s',
    'activitypub:activitypub_activity:save:error' => 'No se puede guardar la actividad ActivityPub en %s',

    'activitypub:activitypub_activity:edit' => 'Editar actividad',
    'activitypub:activitypub_activity:edit:success' => 'Actividad ActivityPub guardada.',
    'activitypub:activitypub_activity:edit:error' => 'No se puede guardar la actividad ActivityPub.',

    'activitypub:reply:by' => 'Respuesta de %s',
    'activitypub:reply:on' => 'Respuesta en %s',
    'activitypub:reply:on:this' => 'Esta es una respuesta en %s',

    'activitypub:interactions:error' => 'No se pudo encontrar tu endpoint de suscripción.',
    'activitypub:interactions:no_object' => 'No se pudo encontrar el objeto.',
    'activitypub:interactions:no_valid' => 'El identificador del actor no es válido.',
    'activitypub:interactions:domain' => 'La instancia remota está bloqueada.',
    'activitypub:interactions:no_type' => 'No se pudo encontrar el tipo de objeto.',
    'activitypub:interactions:activity' => 'No se puede guardar la actividad ActivityPub. Por favor, inténtalo de nuevo.',
    'activitypub:interactions:success' => 'Has enviado una solicitud a %s con éxito. Por favor, espera una respuesta. Se te notificará al respecto.',

    'activitypub:resolve:service:domain_blocked' => 'El dominio %s está bloqueado globalmente.',
    'activitypub:resolve:service:invalid_url' => 'La URL %s no es válida.',
    'activitypub:resolve:service:bad_response' => 'Respuesta incorrecta de la URL %s',

    'activitypub:private:subject' => 'Nueva mención privada de Fediverse',
    'activitypub:private:body' => "%s escribió:

%s

<p>%s</p>

Para ver el original, toca aquí:
%s",

    'activitypub:attachment' => 'Adjunto',

    'activitypub:events:activity:delete:error' => 'Error al crear la actividad Delete de la Bandeja de salida para este GUID: %s',

    // Collections
    'item:user:federated' => 'Usuario remoto',
    'collection:user:federated' => 'Usuarios remotos',

    'item:group:federated' => 'Grupo remoto',
    'collection:group:federated' => 'Grupos remotos',

    'item:object:federated' => 'Objeto remoto',
    'collection:object:federated' => 'Objetos remotos',

    'edit:user:federated' => 'Editar Perfil',

    'activitypub:post:federated' => 'Publicación de %s',
    'activitypub:post:federated:on' => 'en %s',

    'activitypub:object:save:error' => 'Error al guardar el objeto en esto: %s',

    'activitypub:search' => 'Buscar en Fediverse',
    'activitypub:search:label' => 'Buscar o pegar URL',
    'activitypub:search:help' => 'Buscar actividades y actores remotos. 
La búsqueda de ActivityPub busca usuarios remotos como @name@example.com, name@example.com o https://example.com/path_to/user.
También busca actividades remotas proporcionando el identificador URL.',
    'activitypub:search:no_results' => 'No hay resultados.',
    'activitypub:search:error:query' => 'Proporciona una consulta de búsqueda válida',
    'process:searching' => 'Buscando',
    'activitypub:search:remote_url' => 'Ver en URL remota',

    // river
    'river:object:federated:create' => '%s publicó un %s',
    'river:object:federated:comment' => '%s comentó en %s',

    //members
    'collection:user:user:local' => 'Local',
    'members:title:local' => 'Miembros locales',
    'collection:user:user:remote' => 'Remoto',
    'members:title:remote' => 'Miembros remotos',
];