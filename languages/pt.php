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
    'activitypub:webfinger:resource:empty' => 'Recurso inválido',
    'activitypub:webfinger:resource:no_match' => "O host solicitado - %s não corresponde ao host real - %s",
    'activitypub:webfinger:resource:no_user' => 'Acesso negado para a conta solicitada',

    // GENERAL
    'admin:activitypub' => 'ActivityPub',
    'settings:activitypub' => 'ActivityPub',

    'admin:activitypub:settings' => 'Configuração básica',
    'settings:activitypub:settings' => 'Configuração básica',

    'settings:activitypub:permissions' => 'Permissões',
    'settings:activitypub:permissions:enable_activitypub' => 'Permitir que os usuários habilitem o ActivityPub para a conta',
    'settings:activitypub:permissions:enable_group' => 'Habilitar ActivityPub para Grupos',
    'settings:activitypub:permissions:resolve_remote' => 'Permitir que os usuários resolvam atividades e atores remotos',
    'settings:activitypub:permissions:resolve_remote:help' => 'Se não estiver habilitado, a pesquisa remota no formulário de pesquisa não será possível.',
    'admin:activitypub:types' => 'Tipos',
    'settings:activitypub:types:core' => 'Tipos principais',
    'settings:activitypub:types:dynamic' => 'Tipos dinâmicos',
    'settings:activitypub:types:select' => '- Selecionar -',

    'activitypub:object:aptype' => 'Objeto ActivityPub: %s',

    'settings:activitypub:types:dynamic:subtype' => 'Objeto Elgg',
    'settings:activitypub:types:dynamic:aptype' => 'Objeto ActivityPub',

    'admin:activitypub:activities' => 'Atividades',
    'activitypub:activities:guid' => 'GUID',
    'activitypub:activities:created' => 'Criado',
    'activitypub:activities:collection' => 'Coleção',
    'activitypub:activities:activity_type' => 'Tipo',
    'activitypub:activities:actor' => 'Ator',
    'activitypub:activities:activity_object' => 'Objeto',
    'activitypub:activities:queued' => 'Na fila',
    'activitypub:activities:processed' => 'Processado',
    'activitypub:activities:status' => 'Status',
    'activitypub:activities:actions' => 'Ações',

    'activitypub:activities:published' => 'Publicado',
    'activitypub:activities:unpublished' => 'Não publicado',
    'activitypub:activities:none' => 'Nenhuma atividade ActivityPub encontrada',
    'activitypub:activities:friendlytime' => 'd/m/Y - H:i',

    'settings:activitypub:global' => 'Controlar domínios',
    'settings:activitypub:global:help' => 'Os domínios na lista branca têm prioridade: 
	<div>- se ambos os campos estiverem preenchidos, a lista branca será preferida, mas os bloqueados serão ignorados;</div>
- se apenas a lista branca estiver preenchida, apenas os domínios desta lista serão permitidos globalmente.',
    'settings:activitypub:global:whitelisted_domains' => 'Domínios na lista branca globalmente',
    'settings:activitypub:global:whitelisted_domains:help' => 'Permitir que domínios enviem solicitações ao seu aplicativo. Insira os domínios um por linha.',
    'settings:activitypub:global:blocked_domains' => 'Domínios bloqueados globalmente',
    'settings:activitypub:global:blocked_domains:help' => 'Bloquear domínios de enviar solicitações ao seu aplicativo. Insira os domínios um por linha.',

    'settings:activitypub:content' => 'Conteúdo',
    'settings:activitypub:content:remote_user_searchable' => 'Usuários remotos pesquisáveis',
    'settings:activitypub:content:remote_user_searchable:help' => 'Se habilitado, usuários locais podem pesquisar usuários remotos no aplicativo Elgg.',
    'settings:activitypub:content:remote_group_searchable' => 'Grupos remotos pesquisáveis',
    'settings:activitypub:content:remote_group_searchable:help' => 'Se habilitado, usuários locais podem pesquisar grupos remotos no aplicativo Elgg.',
    'settings:activitypub:content:remote_object_searchable' => 'Objetos remotos pesquisáveis',
    'settings:activitypub:content:remote_object_searchable:help' => 'Se habilitado, usuários locais podem pesquisar objetos remotos no aplicativo Elgg.',
    'settings:activitypub:content:objects_slugs' => 'Adicionar slugs de URL de objetos',
    'settings:activitypub:content:objects_slugs:help' => 'Para atividades, verificaremos a presença de nomes de subtipos nos links. Normalmente, esse nome é equivalente ao subtipo, por exemplo, em "domain.com/blog/view/123/title-of-the-post/", "blog" significa o subtipo "blog". Mas às vezes os links podem ter outros nomes, por exemplo em "domain.com/stories/view/123/title-of-the-post/" "stories" não é equivalente ao subtipo "story". Nesses casos, especifique esses slugs de URL aqui. Separe as palavras com vírgulas.',

    'settings:activitypub:outbox' => 'Caixa de saída',
    'settings:activitypub:outbox:process_outbox_handler' => 'Enviar atividades',
    'settings:activitypub:outbox:process_outbox_handler:help' => 'As atividades na Caixa de saída não são enviadas imediatamente, mas são preparadas e armazenadas em uma fila.',
    'settings:activitypub:outbox:remove_outbox_activities' => 'Remover atividades não publicadas',
    'settings:activitypub:outbox:remove_outbox_activities:help' => 'Remove as atividades na fila, não processadas e não publicadas na Caixa de saída após um dia quando algo dá errado com elas. Deixe desabilitado para mantê-las todas.',

    'settings:activitypub:inbox' => 'Caixa de entrada',
    'settings:activitypub:inbox:process_inbox_handler' => 'Processar entrada',
    'settings:activitypub:inbox:process_inbox_handler:help' => 'As atividades na Caixa de entrada que precisam ser processadas (por exemplo, Create, com ou sem resposta) não são processadas imediatamente, mas armazenadas em uma fila.',
    'settings:activitypub:inbox:remove_inbox_activities' => 'Remover atividades não publicadas',
    'settings:activitypub:inbox:remove_inbox_activities:help' => 'Remove as atividades na fila, não processadas e não publicadas na Caixa de entrada após um dia quando algo dá errado com elas. Deixe desabilitado para mantê-las todas.',
    'settings:activitypub:inbox:import_inbox' => 'Intervalo para importar caixas de entrada',
    'settings:activitypub:inbox:import_inbox:help' => "<div>Se sua caixa de entrada não receber atividade do usuário remoto, você pode importá-la forçadamente. Defina o intervalo em que o cron verificará todas as caixas de saída de todos os usuários remotos que seguem seus usuários locais. Por padrão, a importação está desabilitada.</div>
Nota: Isso pode aumentar a carga no seu servidor.",

    'settings:activitypub:server' => 'Servidor',
    'settings:activitypub:server:instance' => 'Parâmetros da instância',
    'settings:activitypub:server:instance:host' => 'host',
    'settings:activitypub:server:instance:host:help' => 'O host padrão é localhost. Se você quiser ser acessível a partir de uma rede, pode passar um host personalizado.',
    'settings:activitypub:server:instance:port' => 'porta',
    'settings:activitypub:server:instance:port:help' => 'A porta padrão é 443. Se você quiser personalizá-la, pode passar um parâmetro de porta.',
    'settings:activitypub:server:instance:types' => 'tipos',
    'settings:activitypub:server:instance:types:help' => "Esta opção informa à instância qual comportamento adotar quando uma propriedade desconhecida ou um tipo indefinido é encontrado. 
<div>Por padrão, uma instância é configurada no modo 'estrito'.</div>
<div>Quando um tipo não padrão é encontrado, se não for definido como um dialeto, lança uma exceção.</div>
<div>Isso pode ser bloqueador se você estiver trabalhando com muitos tipos de federações.</div>
<div>Portanto, você pode configurar sua instância com um requisito menos rígido de duas maneiras:</div>
<div>- ignore : tipos e propriedades não padrão são ignorados</div>
- include: tipos e propriedades não padrão são definidos e criados no momento.
",
    'settings:activitypub:server:instance:types:strict' => 'estrito',
    'settings:activitypub:server:instance:types:ignore' => 'ignorar',
    'settings:activitypub:server:instance:types:include' => 'incluir',
    'settings:activitypub:server:http' => 'Parâmetros HTTP',
    'settings:activitypub:server:http:timeout' => 'timeout (em segundos)',
    'settings:activitypub:server:http:timeout:help' => 'O timeout padrão para solicitações HTTP é de 10 segundos.',
    'settings:activitypub:server:http:retries' => 'tentativas',
    'settings:activitypub:server:http:sleep' => 'sono (em segundos)',
    'settings:activitypub:server:http:sleep:help' => "Outros servidores federados podem ter alguns problemas e responder com erros HTTP (5xx).
<div>A instância do servidor pode tentar alcançar outra instância. </div>
<div>Por padrão, fará 2 tentativas adicionais ('tentativas') com 5 segundos entre ('sono') cada antes de falhar.</div>
Definir como 0 faria com que nunca tentasse retransmitir sua mensagem.",
    'settings:activitypub:server:cache' => 'Parâmetros de cache',
    'settings:activitypub:server:cache:enable' => 'Habilitar cache',
    'settings:activitypub:server:cache:enable:help' => "O tipo de cache padrão é 'sistema de arquivos'. O cache está ativado por padrão.
<div>Você pode desabilitar o cache de objetos com o parâmetro 'enabled'.</div>",
    'settings:activitypub:server:cache:ttl' => 'ttl (em segundos)',
    'settings:activitypub:server:cache:ttl:help' => "O Time To Live (TTL) de um item é a quantidade de tempo em segundos entre quando esse item é armazenado e quando é considerado obsoleto.
<div>O valor padrão é 3600.</div>",

    'settings:activitypub:development' => 'Desenvolvimento',
	'settings:activitypub:development:help' => 'Os logs são salvos em '. elgg_get_data_path() . 'activitypub/logs/',
    'settings:activitypub:development:server_logger' => 'Saída do log do servidor',
    'settings:activitypub:development:server_logger:help' => 'Por padrão, o driver é Monolog\\Logger. Às vezes, para fins de teste, pode ser adequado habilitar a saída do log.',
    'settings:activitypub:development:log_general_inbox_error' => 'Registrar erros gerais de solicitação',
    'settings:activitypub:development:log_general_inbox_error:help' => 'Registra o erro quando algo dá completamente errado na caixa de entrada, solicitações de interação.',
    'settings:activitypub:development:log_error_signature' => 'Registrar erro de verificação de assinatura',
    'settings:activitypub:development:log_error_signature:help' => 'Registra o erro quando a assinatura não pode ser verificada para solicitações de entrada.',
    'settings:activitypub:development:log_activity_error' => 'Registrar erro de atividade',
    'settings:activitypub:development:log_activity_error:help' => 'Registra erros relacionados à atividade ActivityPub.',

    // SERVICES
    'activitypub:keys:generate:entity:error' => 'Erro ao criar chaves: isso pode ser causado por um problema com permissões de arquivo ou diretório. Verifique os logs ou peça a um administrador.',
    'activitypub:keys:generate:error' => 'Erro ao gerar chaves: %s',
    'activitypub:keys:generate:move:error' => "O arquivo especificado '%s' não pôde ser movido para '%s'.",
    'activitypub:keys:generate:copy:error' => "O arquivo de origem '%s' não pôde ser excluído após copiar para '%s'.",
    'activitypub:keys:signature:create:error' => 'Erro ao criar a assinatura: %s',
    'activitypub:keys:signature:verify:error' => 'Exceção ao verificar a assinatura: %s',
    'activitypub:process:collection:error' => 'ProcessCollectionService - esperado array, obtido $item',

    // USERS
    'settings:activitypub:user:enable_activitypub' => 'Habilitar ActivityPub',
    'settings:activitypub:user:enable_activitypub:help' => 'Você poderá seguir conteúdo no Mastodon e outras plataformas federadas que suportam <a href="https://activitypub.rocks/">ActivityPub</a>.',
    'settings:activitypub:user:enable_discoverable' => 'Destacar perfil e postagens em algoritmos de descoberta',
    'settings:activitypub:user:enable_discoverable:help' => 'Suas postagens públicas e perfil podem ser destacados ou recomendados em plataformas federadas e seu perfil pode ser sugerido a outros usuários.',
    'settings:activitypub:user:domains' => 'Controlar domínios',
    'settings:activitypub:user:domains:help' => '<p>Os domínios na lista branca têm prioridade: se ambos os campos estiverem preenchidos, a lista branca será preferida, mas os bloqueados serão ignorados.</p>
<div>As configurações globais têm prioridade sobre as configurações do usuário: </div>
<div>- se um domínio estiver bloqueado globalmente, sua lista branca com este domínio será ignorada; </div>
- se um domínio estiver permitido globalmente, sua lista negra com este domínio será ignorada.',
    'settings:activitypub:user:whitelisted_domains' => 'Domínios na lista branca',
    'settings:activitypub:user:whitelisted_domains:help' => 'Permitir que domínios enviem solicitações à sua Caixa de entrada. Insira os domínios um por linha. <div>%s</div>',
    'settings:activitypub:user:blocked_domains' => 'Domínios bloqueados',
    'settings:activitypub:user:blocked_domains:help' => 'Bloquear domínios de enviar solicitações à sua Caixa de entrada. Insira os domínios um por linha. <div>%s</div>',
    'activitypub:global_whitelisted_domains' => 'Domínios na lista branca globalmente',
    'activitypub:global_blocked_domains' => 'Domínios bloqueados globalmente',

    'activitypub:user:is_actor:header' => 'Seu identificador Fediverse para este aplicativo é <strong>%s</strong>. Tente digitar <em>%s</em> na pesquisa do Mastodon ou outras plataformas federadas.',
    'activitypub:user:disable' => 'ActivityPub não está habilitado para sua conta. <a href="%s">Habilitar ActivityPub</a>',
    'activitypub:user' => 'ActivityPub',
    'activitypub:user:settings' => 'Ferramenta ActivityPub',

    'activitypub:user:follow' => 'Seguir',
    'activitypub:user:follow:title' => 'Seguir ActivityPub @%s',
    'activitypub:user:follow:label' => 'Identificador',
    'activitypub:user:follow:help' => 'Você pode seguir um usuário do Mastodon ou qualquer outro aplicativo semelhante que use ActivityPub. Pesquise o perfil (%s) na sua instância, ou insira seu nome de usuário aqui e clique no botão Seguir.',
    'activitypub:user:follow:submit' => 'Prosseguir para seguir',
    'activitypub:user:follow:endpoint' => 'Endpoint - %s',
    'activitypub:user:follow:fail' => 'Não foi possível encontrar seu endpoint de inscrição.',
    'activitypub:user:follow:error:handle' => 'Seu nome de usuário é obrigatório',
    'activitypub:user:follow:error:local_actor' => 'Ator local não encontrado',
    'activitypub:user:follow:error:object' => 'Ator local ou objeto não encontrado',
    'activitypub:user:follow:error:endpoint' => 'Erro ao obter o endpoint de inscrição: %s',
    'activitypub:user:follow:error:domain' => 'A instância remota está bloqueada',

    'activitypub:user:unfollow' => 'Deixar de seguir',
    'activitypub:user:pending' => 'Pendente',

    'activitypub:follow:subject' => 'Novo seguidor',
    'activitypub:follow:body' => "%s o seguiu no %s

Para ver o seguidor, toque aqui:
%s",

    'activitypub:user:remove:remote_friend:failure' => 'Erro ao excluir o relacionamento remote_friend com o usuário local %s',

    // GROUPS
    'groups:tool:activitypub' => 'Habilitar ActivityPub',
    'groups:tool:activitypub:description' => 'Permitir que o ActivityPub se conecte e interaja com este grupo.',

    'groups:tool:activitypub:settings:enable_activitypub' => 'Habilitar ActivityPub',
    'groups:tool:activitypub:settings:enable_activitypub:help' => 'Você poderá seguir conteúdo no Mastodon e outras plataformas federadas que suportam <a href="https://activitypub.rocks/">ActivityPub</a>.',
    'groups:tool:activitypub:settings:enable_discoverable' => 'Destacar perfil e postagens em algoritmos de descoberta',
    'groups:tool:activitypub:settings:enable_discoverable:help' => 'Postagens públicas e o perfil do grupo podem ser destacados ou recomendados em plataformas federadas e o perfil do grupo pode ser sugerido a outros grupos e usuários.',

    'groups:tool:activitypub:settings:domains' => 'Controlar domínios',
    'groups:tool:activitypub:settings:domains:help' => '<p>Os domínios na lista branca têm prioridade: se ambos os campos estiverem preenchidos, a lista branca será preferida, mas os bloqueados serão ignorados.</p>
<div>As configurações globais têm prioridade sobre as configurações do grupo: </div>
<div>- se um domínio estiver bloqueado globalmente, sua lista branca com este domínio será ignorada;</div>
- se um domínio estiver permitido globalmente, sua lista negra com este domínio será ignorada.',
    'groups:tool:activitypub:settings:whitelisted_domains' => 'Domínios na lista branca',
    'groups:tool:activitypub:settings:whitelisted_domains:help' => 'Permitir que domínios enviem solicitações à sua Caixa de entrada. Insira os domínios um por linha. <div>%s</div>',

    'groups:tool:activitypub:settings:blocked_domains' => 'Domínios bloqueados',
    'groups:tool:activitypub:settings:blocked_domains:help' => 'Bloquear domínios de enviar solicitações à sua Caixa de entrada. Insira os domínios um por linha. <div>%s</div>',

    'activitypub:group:settings' => 'Ferramenta ActivityPub',
    'activitypub:group:settings:group' => 'Ferramenta ActivityPub do grupo "%s"',
    'activitypub:group:settings:save' => 'Configurações do grupo salvas.',
    'activitypub:group:settings:error' => 'Erro ao salvar.',
    'activitypub:group:disable' => 'Ferramenta ActivityPub desabilitada. Habilite a ferramenta em <a href="%s">Configurações do grupo</a>',

    'activitypub:group:join' => 'Participar do grupo',
    'activitypub:group:pending' => 'Pendente',
    'activitypub:group:join:title' => 'Participar do grupo "%s"',
    'activitypub:group:join:label' => 'Identificador',
    'activitypub:group:join:help' => 'Você pode participar de um grupo do Mastodon ou qualquer outro aplicativo semelhante que use ActivityPub. Pesquise o perfil do grupo (%s) na sua instância, ou insira seu nome de usuário aqui e clique no botão Participar.',
    'activitypub:group:join:submit' => 'Prosseguir para participar',
    'activitypub:group:join:endpoint' => 'Endpoint - %s',
    'activitypub:group:join:fail' => 'Não foi possível encontrar seu endpoint de inscrição.',
    'activitypub:group:join:error:handle' => 'Seu nome de usuário é obrigatório',
    'activitypub:group:join:error:local_actor' => 'Ator local não encontrado',
    'activitypub:group:join:error:endpoint' => 'Erro ao obter o endpoint de inscrição: %s',
    'activitypub:group:join:error:object' => 'Ator local ou objeto não encontrado',
    'activitypub:group:join:error:domain' => 'A instância remota está bloqueada',

    'activitypub:group:join:subject' => 'Novo membro do grupo',
    'activitypub:group:join:body' => "%s no %s participou do grupo %s

Para ver o membro do grupo, toque aqui:
%s",

    'activitypub:group:request:subject' => 'Nova solicitação para participar do grupo',
    'activitypub:group:request:body' => "%s no %s solicitou participar do grupo %s

Para ver o perfil, toque aqui:
%s",

    'activitypub:group:remove:remote_member:failure' => 'Erro ao excluir o relacionamento remote_member com o grupo local %s',

    // INBOX
    'activitypub:inbox:signature:exception' => 'Exceção de assinatura/seguidor da Caixa de entrada: %s',
    'activitypub:inbox:unsaved' => 'Algumas atividades não foram salvas - Carga: %s',
    'activitypub:inbox:update:error' => 'Erro ao atualizar a atividade existente: %s',
    'activitypub:inbox:general:error' => 'Erro geral da Caixa de entrada: %s - %s',
    'activitypub:inbox:general:exception' => 'Exceção geral da Caixa de entrada em %s linha %s para %s: %s',
    'activitypub:inbox:general:payload' => 'Carga da Caixa de entrada: %s',
    'activitypub:inbox:general:blocked' => 'Bloqueado na Caixa de entrada: %s',
    'activitypub:inbox:general:payload:empty' => 'A carga deve ser fornecida. JSON: %s',
    'activitypub:inbox:general:payload:wrong_type' => 'Tipo de atividade incorreto na carga. Deve ser: %s Retorno: %s',
    'activitypub:inbox:general:payload:empty:actor' => 'Não há ator ou id na carga: %s',

    'activitypub:inbox:post_save:accept:error' => 'Erro ao salvar a atividade Accept nesta atividade: %s',
    'activitypub:inbox:post_save:move:error' => 'Erro ao salvar a atividade Move nesta atividade: %s',

    // OUTBOX
    'activitypub:outbox:follow:success' => 'Solicitação de seguimento enviada',
    'activitypub:outbox:follow:error' => 'Erro ao salvar a atividade Follow na criação do relacionamento de amizade: Usuário local - %s, Usuário federado - %s',
    'activitypub:outbox:join:success' => 'Solicitação de participação enviada',
    'activitypub:outbox:join:error' => 'Erro ao salvar a atividade Join na criação da associação: Usuário local - %s, Grupo federado - %s',
    'activitypub:outbox:undo:error' => 'Erro ao salvar a atividade Undo na exclusão do relacionamento de amizade: Usuário local - %s, Usuário federado - %s',
    'activitypub:outbox:post_proccess:announce:error' => 'Erro no pós-processamento da atividade Announce nesta atividade: %s',
    'activitypub:outbox:import_feed:created' => '%s FederatedObject foram criados a partir do URL: %s',
    'activitypub:outbox:import_feed:error:outbox_url' => 'ActivityPub não conseguiu encontrar a página da Caixa de saída. URL: %s',
    'activitypub:outbox:import_feed:error:first_page' => 'ActivityPub não conseguiu encontrar a primeira página da Caixa de saída. URL: %s',

    // ACTIVITY
    'item:object:activitypub_activity' => 'Atividade ActivityPub',
    'collection:object:activitypub_activity' => 'Atividades ActivityPub',
    'activitypub_activity:none' => 'Nenhuma atividade ActivityPub encontrada.',
    'activitypub_activity:count' => 'Itens na fila: %s',

    'activitypub:activitypub_activity' => 'Atividade ActivityPub %s',
    'activitypub:activitypub_activity:save:error' => 'Não é possível salvar a atividade ActivityPub em %s',

    'activitypub:activitypub_activity:edit' => 'Editar atividade',
    'activitypub:activitypub_activity:edit:success' => 'Atividade ActivityPub salva.',
    'activitypub:activitypub_activity:edit:error' => 'Não é possível salvar a atividade ActivityPub.',

    'activitypub:reply:by' => 'Resposta de %s',
    'activitypub:reply:on' => 'Resposta em %s',
    'activitypub:reply:on:this' => 'Esta é uma resposta em %s',

    'activitypub:interactions:error' => 'Não foi possível encontrar seu endpoint de inscrição.',
    'activitypub:interactions:no_object' => 'Não foi possível encontrar o objeto.',
    'activitypub:interactions:no_valid' => 'O identificador do ator não é válido.',
    'activitypub:interactions:domain' => 'A instância remota está bloqueada.',
    'activitypub:interactions:no_type' => 'Não foi possível encontrar o tipo do objeto.',
    'activitypub:interactions:activity' => 'Não é possível salvar a atividade ActivityPub. Tente novamente.',
    'activitypub:interactions:success' => 'Você enviou uma solicitação com sucesso para %s. Aguarde uma resposta. Você será notificado sobre isso.',

    'activitypub:resolve:service:domain_blocked' => 'O domínio %s está bloqueado globalmente.',
    'activitypub:resolve:service:invalid_url' => 'A URL %s não é válida.',
    'activitypub:resolve:service:bad_response' => 'Resposta ruim da URL %s',

    'activitypub:private:subject' => 'Nova menção privada do Fediverse',
    'activitypub:private:body' => "%s escreveu:

%s

<p>%s</p>

Para ver o original, toque aqui:
%s",

    'activitypub:attachment' => 'Anexo',

    'activitypub:events:activity:delete:error' => 'Erro ao criar a atividade Delete da Caixa de saída para este GUID: %s',

    // Collections
    'item:user:federated' => 'Usuário remoto',
    'collection:user:federated' => 'Usuários remotos',

    'item:group:federated' => 'Grupo remoto',
    'collection:group:federated' => 'Grupos remotos',

    'item:object:federated' => 'Objeto remoto',
    'collection:object:federated' => 'Objetos remotos',

    'edit:user:federated' => 'Editar Perfil',

    'activitypub:post:federated' => 'Postagem por %s',
    'activitypub:post:federated:on' => 'em %s',

    'activitypub:object:save:error' => 'Erro ao salvar o objeto nisto: %s',

    'activitypub:search' => 'Buscar no Fediverse',
    'activitypub:search:label' => 'Buscar ou colar URL',
    'activitypub:search:help' => 'Buscar atividades e atores remotos. 
A busca do ActivityPub procura usuários remotos como @name@example.com, name@example.com ou https://example.com/path_to/user.
Também procura atividades remotas fornecendo o identificador URL.',
    'activitypub:search:no_results' => 'Sem resultados.',
    'activitypub:search:error:query' => 'Forneça uma consulta de busca válida',
    'process:searching' => 'Buscando',
    'activitypub:search:remote_url' => 'Ver em URL remoto',

    // river
    'river:object:federated:create' => '%s publicou um %s',
    'river:object:federated:comment' => '%s comentou em %s',

    //members
    'collection:user:user:local' => 'Local',
    'members:title:local' => 'Membros locais',
    'collection:user:user:remote' => 'Remoto',
    'members:title:remote' => 'Membros remotos',
];