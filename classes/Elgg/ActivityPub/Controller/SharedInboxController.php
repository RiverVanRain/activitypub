<?php

/**
 * ActivityPub
 * @author Nikolai Shcherbin
 * @license GNU Affero General Public License version 3
 * @copyright (c) Nikolai Shcherbin 2024
 * @link https://wzm.me
**/

namespace Elgg\ActivityPub\Controller;

use Elgg\ActivityPub\Entity\ActivityPubActivity;
use Elgg\ActivityPub\Helpers\JsonLdHelper;

class SharedInboxController
{
    /**
     * Shared Inbox routing callback.
     */
    public function __invoke(\Elgg\Request $request): \Elgg\Http\Response
    {
        $status = 400;

        $response = new \Elgg\Http\ErrorResponse('', $status);

        if ($request->getMethod() !== 'POST') {
            return $response;
        }

        $payload = json_decode((string) $request->getHttpRequest()->getContent(), true);

        if (!isset($payload)) {
            if (elgg()->activityPubLogger->isEnabled('inbox')) {
                elgg()->activityPubLogger->log(elgg_echo('activitypub:inbox:general:payload:empty', [(string) $request->getHttpRequest()->getContent()]), 'inbox');
            }

            return $response;
        }

        if (!JsonLdHelper::isSupportedContext($payload)) {
            return $response;
        }

        $actor = JsonLdHelper::getValueOrId($payload['actor']);
        $id = JsonLdHelper::getValueOrId($payload['id']);

        if (empty($actor) || empty($id)) {
            if (elgg()->activityPubLogger->isEnabled('inbox')) {
                elgg()->activityPubLogger->log(elgg_echo('activitypub:inbox:general:payload:empty:actor', [(string) $request->getHttpRequest()->getContent()]), 'inbox');
            }

            return $response;
        }

        // POST
        try {
            // Shared inbox must be explicitly enabled for public access.
            if (!(bool) elgg_get_plugin_setting('inbox_shared_enabled', 'activitypub')) {
                $status = 403;

                $response = new \Elgg\Http\ErrorResponse('', $status);

                if (elgg()->activityPubLogger->isEnabled('inbox')) {
                    elgg()->activityPubLogger->log(elgg_echo('activitypub:inbox:shared:disabled'), 'inbox');
                }

                $response->setHeaders([
                    'Accept' => 'application/activity+json, application/ld+json; profile="https://www.w3.org/ns/activitystreams"',
                    'Content-Type' => 'application/activity+json; charset=utf-8',
                ]);

                return $response;
            }

            if (!(bool) elgg()->activityPubUtility->domainIsGlobalBlocked($actor)) {
                $entity = elgg()->activityPubManager->getEntityFromUri($actor);

                if ($entity instanceof \Elgg\ActivityPub\Entity\FederatedUser) {
                    $isFollowee = $this->isFollowee($entity);

                    // When 'require follow' is enabled, timeline activities are only published
                    // if the actor is followed by at least one local user, even with a valid signature.
                    $inbox_require_follow = (bool) elgg_get_plugin_setting('inbox_require_follow', 'activitypub');
                    $requireFollowCheck = $inbox_require_follow && isset($payload['type'])
                        && in_array($payload['type'], elgg()->activityPubUtility->getTimelineTypes());

                    if ($isFollowee || !$requireFollowCheck) {
                        // The signature check is used to set the status of the activity.
                        // There is a big chance some might fail depending how the request is
                        // signed and which RFC version is used. In case the verification
                        // fails, we rejects request.
                        try {
                            $published = elgg()->activityPubSignature->verifySignature($request->getHttpRequest(), $actor, elgg()->activityPubUtility->getServer());

                            if (!$published && isset($payload['type']) && in_array($payload['type'], elgg()->activityPubUtility->getTimelineTypes())) {
                                $published = $isFollowee;
                            }
                        } catch (\Exception $e) {
                            $published = false;
                            if (elgg()->activityPubLogger->isEnabled('signature')) {
                                elgg()->activityPubLogger->log(elgg_echo('activitypub:inbox:signature:exception', [$e->getMessage()]), 'signature');
                            }
                        }

                        // Get the object.
                        $object = $this->getObject($payload);

                        elgg_call(ELGG_IGNORE_ACCESS | ELGG_SHOW_DISABLED_ENTITIES, function () use ($entity, $id, &$payload, $actor, $object, $published, $request) {
                            $activity = new ActivityPubActivity();
                            $activity->owner_guid = (int) $entity->guid;
                            $activity->setMetadata('collection', ActivityPubActivity::INBOX);
                            $activity->setMetadata('external_id', $id);
                            $activity->setMetadata('activity_type', $payload['type']);
                            $activity->setMetadata('actor', $actor);
                            $activity->setMetadata('activity_object', $object);
                            $activity->setMetadata('payload', (string) $request->getHttpRequest()->getContent());
                            $activity->setMetadata('status', (int) $published);

                            if (is_array($payload['object'])) {
                                if (!empty($payload['object']['content'])) {
                                    $activity->setMetadata('content', (string) $payload['object']['content']);
                                }

                                if (!empty($payload['object']['inReplyTo'])) {
                                    $activity->setMetadata('reply', (string) $payload['object']['inReplyTo']);
                                }
                            }

                            if ((bool) $activity->preInboxSave($entity)) {
                                $activity->save();
                            } elseif (elgg()->activityPubLogger->isEnabled('inbox')) {
                                elgg()->activityPubLogger->log(elgg_echo('activitypub:inbox:unsaved', [print_r($payload, true)]), 'inbox');
                            }
                        });

                        $status = 202;

                        $response = new \Elgg\Http\OkResponse('', $status);

                        $response->setHeaders([
                            'Accept' => 'application/activity+json, application/ld+json; profile="https://www.w3.org/ns/activitystreams"',
                            'Content-Type' => 'application/activity+json; charset=utf-8',
                        ]);
                    } else {
                        $status = 403;

                        $response = new \Elgg\Http\ErrorResponse('', $status);

                        if (elgg()->activityPubLogger->isEnabled('inbox')) {
                            elgg()->activityPubLogger->log(elgg_echo('activitypub:inbox:shared:not_followed', [$actor]), 'inbox');
                        }

                        $response->setHeaders([
                            'Accept' => 'application/activity+json, application/ld+json; profile="https://www.w3.org/ns/activitystreams"',
                            'Content-Type' => 'application/activity+json; charset=utf-8',
                        ]);
                    }
                }
            } else {
                $status = 403;

                $response = new \Elgg\Http\ErrorResponse('', $status);

                if (elgg()->activityPubLogger->isEnabled('inbox')) {
                    elgg()->activityPubLogger->log(elgg_echo('activitypub:inbox:general:blocked', [$actor]), 'inbox');
                }
            }

            $response->setHeaders([
                'Accept' => 'application/activity+json, application/ld+json; profile="https://www.w3.org/ns/activitystreams"',
                'Content-Type' => 'application/activity+json; charset=utf-8',
            ]);
        } catch (\Exception $e) {
            if (elgg()->activityPubLogger->isEnabled('inbox')) {
                elgg()->activityPubLogger->log(elgg_echo('activitypub:inbox:general:error', [$e->getMessage(), (string) $request->getHttpRequest()->getContent()]), 'inbox');
            }
        }

        /*
        // WIP
        $proccessCollectionService = elgg()->activityPubProcessCollection;
        $proccessCollectionService
            ->withJson($payload)
            ->withActor($actor)
            ->process();

        return new JsonActivityResponse([]);
        */

        return $response;
    }

    /**
     * Returns if the actor is followee or follower.
     *
     * @param ElggEntity $entity
     *
     * @return bool
     */
    protected function isFollowee($entity): bool
    {
        $count = elgg_call(ELGG_IGNORE_ACCESS, function () use ($entity) {
            return $entity->countEntitiesFromRelationship('remote_friend');
        });

        return $count > 0;
    }

    /**
     * Gets the object.
     *
     * @param $payload
     *
     * @return mixed|string
     */
    protected function getObject($payload)
    {
        $object = '';

        if (isset($payload['object'])) {
            if (is_array($payload['object']) && isset($payload['object']['object'])) {
                if ($payload['type'] === 'Accept' && isset($payload['object']['actor'])) {
                    $object = $payload['object']['actor'];
                } else {
                    $object = $payload['object']['object'];
                }
            } elseif (is_array($payload['object']) && isset($payload['object']['id'])) {
                $object = $payload['object']['id'];
            } elseif ($payload['type'] === 'Move' && !empty($payload['target'])) {
                $object = $payload['target'];
            } elseif (is_string($payload['object'])) {
                $object = $payload['object'];
            }
        }

        return $object;
    }
}
