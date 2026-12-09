<?php

namespace Elgg\ActivityPub\Services;

use Elgg\ActivityPub\Entity\ActivityPubActivity;
use Elgg\Traits\Di\ServiceFacade;
use GuzzleHttp\Exception\RequestException;

class ActivityPubProcessClient
{
    use ServiceFacade;

    /**
     * Returns registered service name
     * @return string
     */
    public static function name()
    {
        return 'activityPubProcessClient';
    }

    /**
     * {@inheritdoc}
     */
    public function __get($name)
    {
        return $this->$name;
    }

    /**
     * Prepare the outbox queue.
     *
     * Based on the host of the followers, a queue item will be created per host
     * so that when the actual items are send out, we can more easily catch
     * exceptions (e.g. host not found, timeouts etc.) and that other requests to
     * different hosts don't fail.
     *
     * @param int $time_limit
     * How long in seconds this method may run.
     *
     * @return mixed
     */
    public function prepareOutboxQueue()
    {
        $activities = elgg_call(ELGG_IGNORE_ACCESS, function () {
            return elgg_get_entities([
                'types' => 'object',
                'subtypes' => ActivityPubActivity::SUBTYPE,
                'metadata_name_value_pairs' => [
                    [
                        'name' => 'queued',
                        'value' => 1,
                    ],
                    [
                        'name' => 'processed',
                        'value' => 0,
                    ],
                    [
                        'name' => 'collection',
                        'value' => ActivityPubActivity::OUTBOX,
                    ],
                ],
                'limit' => false,
                'batch' => true,
                'batch_size' => 50,
                'batch_inc_offset' => false,
            ]);
        });

        if (!empty($activities)) {
            foreach ($activities as $activity) {
                try {
                    // Build activity
                    $build = $activity->buildActivity();

                    // Send to.
                    $inboxes = [];
                    $targets = [];
                    $owner = $activity->getOwnerEntity();
                    $audience_actor = ($owner instanceof \ElggGroup)
                        ? (string) elgg()->activityPubUtility->getActivityPubID($owner)
                        : $activity->getActor();
                    $followers_url = $audience_actor . '/followers';
                    $group_url = elgg_generate_url('view:activitypub:group', [
                        'guid' => (int) $activity->owner_guid
                    ]);

                    if (!empty($build['to'])) {
                        foreach ($build['to'] as $t) {
                            if ($t != ActivityPubActivity::PUBLIC_URL && !in_array($t, [$followers_url, $group_url])) {
                                $targets[] = $t;
                            }
                        }
                    }

                    if (elgg()->activityPubLogger->isEnabled('inbox')) {
                        elgg()->activityPubLogger->log("buildActivity:\n" . print_r($build, true));
                    }

                    // Add followers.
                    if ($this->notifyFollowers($followers_url, $build, $group_url)) {
                        // Get followers.
                        $followers = elgg_call(ELGG_IGNORE_ACCESS, function () use ($audience_actor) {
                            return elgg_get_entities([
                                'types' => 'object',
                                'subtypes' => ActivityPubActivity::SUBTYPE,
                                'metadata_name_value_pairs' => [
                                    [
                                        'name' => 'status',
                                        'value' => 1,
                                    ],
                                    [
                                        'name' => 'processed',
                                        'value' => 1,
                                    ],
                                    [
                                        'name' => 'activity_type',
                                        'value' => ['Follow', 'Join'],
                                    ],
                                    [
                                        'name' => 'activity_object',
                                        'value' => $audience_actor,
                                    ],
                                ],
                                'limit' => 0,
                                'batch' => true,
                                'batch_size' => 50,
                                'batch_inc_offset' => false,
                            ]);
                        });

                        foreach ($followers as $follower) {
                            $targets[] = $follower->getActor();
                        }
                    }

                    // Create inboxes based on host.
                    foreach ($targets as $target) {
                        $parsed = parse_url($target);
                        $inboxes[$parsed['host']][] = $target;
                    }

                    if (elgg()->activityPubLogger->isEnabled('inbox')) {
                        elgg()->activityPubLogger->log("inboxes:\n" . print_r($inboxes, true));
                    }

                    if (!empty($inboxes)) {
                        foreach ($inboxes as $targets) {
                            $this->handleOutboxQueue($activity, $build, $targets);
                        }
                    }
                } catch (\Exception $e) {
                    if (elgg()->activityPubLogger->isEnabled('inbox')) {
                        elgg()->activityPubLogger->log("Outbox prepare general exception in {$e->getFile()} line {$e->getLine()} for {$activity->id()}: {$e->getMessage()}");
                    }
                }

                try {
                    $activity->setMetadata('queued', 0);
                    $activity->setMetadata('processed', 1);
                    $activity->setMetadata('status', 1);

                    // Scheduler integration.
                    if (!empty((string) $activity->entity_subtype) && !empty((int) $activity->entity_guid)) {
                        $entity = get_entity((int) $activity->entity_guid);

                        if ($entity instanceof \ElggEntity && (bool) $entity->scheduling_enable && !(bool) $entity->scheduling_prevent) {
                            $activity->setMetadata('status', 0);
                        }
                    }

                    $activity->save();
                    $activity->postOutboxProcess();
                } catch (\Exception $ignored) {
                }
            }
        }
    }

    /**
     * Handles the Outbox queue.
     *
     * @param \Elgg\ActivityPub\Entity\ActivityPubActivity $activityPubActivity
     *   The activity.
     * @param $build
     *   The build for this activity.
     * @param $targets
     *   The targets to send to.
     */
    public function handleOutboxQueue(ActivityPubActivity $activity, array $build = [], array $targets = [])
    {
        $server = elgg()->activityPubUtility->getServer();

        $inboxes = [];

        $build['@context'] = ActivityPubActivity::CONTEXT_URL;

        try {
            $actor = $activity->getOwnerEntity();
            // Get inboxes.
            foreach ($targets as $target) {
                $target_actor = null;
                try {
                    $target_actor = $server->actor($target);
                } catch (\Exception $ignored) {
                }

                if ($target_actor) {
                    $inbox = $target_actor->get('inbox');

                    if ($activity->canUseSharedInbox() && ($endpoints = $target_actor->get('endpoints')) && !empty($endpoints['sharedInbox'])) {
                        $inbox = $endpoints['sharedInbox'];
                    }

                    if (is_string($inbox)) {
                        $inboxes[$inbox] = $inbox;
                    }
                } else {
                    // Remote actor could not be resolved (404 Gone, 404 Not Found, timeout,
                    // certificate error, etc.). Unpublish follow/accept activities pointing
                    // to this dead actor so the social graph stays consistent.
                    if (in_array($activity->getActivityType(), ['Follow', 'Join', 'Accept'])) {
                        $this->unpublishFollowsAndAcceptsByActor($target);
                    }
                }
            }

            if (!empty($inboxes)) {
                $keyId = $activity->getActor();

                // Create digest.
                $json = json_encode($build, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
                $digest = elgg()->activityPubSignature->createDigest($json);

                foreach ($inboxes as $inbox) {
                    $parsed = parse_url($inbox);
                    $host = $parsed['host'];
                    $path = $parsed['path'];
                    $date = gmdate('D, d M Y H:i:s T', time());

                    // Create signature.
                    if ($actor instanceof \ElggUser) {
                        $name = (string) $actor->username;
                    } elseif ($actor instanceof \ElggGroup) {
                        $name = (string) $actor->activitypub_groupname;
                    }

                    $signature = elgg()->activityPubSignature->createSignature($name, $host, $path, $digest, $date);

                    // WIP - it doesn't seem to work yet -
                    /*
                    // FEP-8fcf: Followers collection synchronization across servers
                    if ($actor instanceof \ElggUser) {
                        $collectionId = elgg_generate_url('view:activitypub:user:followers', [
                            'guid' => (int) $actor->guid
                        ]);
                        $url = elgg_generate_url('activitypub:user:followers:synchronization', [
                            'guid' => (int) $actor->guid
                        ]);
                    } else if ($actor instanceof \ElggGroup) {
                        $collectionId = elgg_generate_url('view:activitypub:group:followers', [
                            'guid' => (int) $actor->guid
                        ]);
                        $url = elgg_generate_url('activitypub:group:followers:synchronization', [
                            'guid' => (int) $actor->guid
                        ]);
                    }

                    $followers = elgg()->activityPubUtility->getFollowersIds($actor);

                    $synchronization = '';
                    foreach ($followers as $follower) {
                        $hash = hash('sha256', $follower);
                        $synchronization .= hex2bin($hash);
                    }

                    $synchronization = bin2hex($synchronization);
                    */

                    $headers = [
                        'Accept' => 'application/activity+json, application/ld+json; profile="https://www.w3.org/ns/activitystreams"',
                        'Content-Type' => 'application/activity+json; charset=utf-8',
                        'Host' => $host,
                        'Date' => $date,
                        'Digest' => $digest,
                        'Signature' => 'keyId="' . $keyId . '#main-key",headers="(request-target) host date digest",signature="' . base64_encode($signature) . '",algorithm="rsa-sha256"',
                        //'Collection-Synchronization' => 'collectionId="' . $collectionId . '", url="' . $url . '", digest="' . $synchronization . '"',
                    ];

                    try {
                        $response = elgg()->activityPubUtility->http_client()->post($inbox, ['body' => $json, 'headers' => $headers]);
                        $code = $response->getStatusCode();
                        $body = (string) $response->getBody();

                        if (elgg()->activityPubLogger->isEnabled('inbox')) {
                            elgg()->activityPubLogger->log("Outbox response to {$inbox} for {$activity->guid}: code: {$code} - {$body}");
                        }
                    } catch (RequestException $e) {
                        if (elgg()->activityPubLogger->isEnabled('inbox')) {
                            elgg()->activityPubLogger->log("Outbox exception to {$inbox} for {$activity->guid} to {$inbox}: {$e->getMessage()}");
                        }

                        // Unpublish follow/accept activities if the remote actor is gone or unreachable.
                        $message = $e->getMessage();
                        if (str_contains($message, '410 Gone')
                            || str_contains($message, '404 Not Found')
                            || str_contains($message, 'Connection timed out')
                            || str_contains($message, 'no alternative certificate')) {
                            $actor = $this->deriveActorFromInbox($inbox);
                            if ($actor) {
                                $this->unpublishFollowsAndAcceptsByActor($actor);
                            }
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            if (elgg()->activityPubLogger->isEnabled('inbox')) {
                elgg()->activityPubLogger->log("Outbox general exception in {$e->getFile()} line {$e->getLine()} for {$activity->guid}: {$e->getMessage()}");
            }
        }
    }

    /**
     * Handles the Inbox queue.
     *
     * @param int $time_limit  How long in seconds this command may run.
     *
     */
    public function handleInboxQueue()
    {
        $activities = elgg_call(ELGG_IGNORE_ACCESS, function () {
            return elgg_get_entities([
                'types' => 'object',
                'subtypes' => ActivityPubActivity::SUBTYPE,
                'metadata_name_value_pairs' => [
                    [
                        'name' => 'queued',
                        'value' => 1,
                    ],
                    [
                        'name' => 'processed',
                        'value' => 0,
                    ],
                    [
                        'name' => 'collection',
                        'value' => ActivityPubActivity::INBOX,
                    ],
                ],
                'limit' => false,
                'batch' => true,
                'batch_size' => 50,
                'batch_inc_offset' => false,
            ]);
        });

        if (!empty($activities)) {
            foreach ($activities as $activity) {
                try {
                    $result = $activity->doInboxProcess();

                    if ($result === false) {
                        if (elgg()->activityPubLogger->isEnabled('inbox')) {
                            elgg()->activityPubLogger->log(elgg_echo('activitypub:inbox:general:exception', [__FILE__, __LINE__, (int) $activity->guid, 'doInboxProcess returned false']));
                        }

                        $activity->setMetadata('queued', 0);

                        continue;
                    }
                } catch (\Exception $e) {
                    if (elgg()->activityPubLogger->isEnabled('inbox')) {
                        elgg()->activityPubLogger->log(elgg_echo('activitypub:inbox:general:exception', [$e->getFile(), $e->getLine(), (int) $activity->guid, $e->getMessage()]));
                    }

                    continue;
                }

                try {
                    $activity->setMetadata('queued', 0);
                    $activity->setMetadata('processed', 1);
                    $activity->setMetadata('status', 1);

                    $activity->save();
                    $result = $activity->postSaveProcess();
                    if ($result === false) {
                        if (elgg()->activityPubLogger->isEnabled('inbox')) {
                            elgg()->activityPubLogger->log(elgg_echo('activitypub:inbox:general:exception', [__FILE__, __LINE__, (int) $activity->guid, 'postSaveProcess returned false']));
                        }
                        
                        continue;
                    }
                } catch (\Exception $ignored) {
                    continue;
                }
            }
        }
    }

    /**
     * Notify followers.
     *
     * @param $followers_url
     * @param $build
     *
     * @return false
     */
    protected function notifyFollowers($followers_url, array $build = [], $actor_url = null)
    {
        $return = false;

        if ((isset($build['to']) && in_array($followers_url, $build['to'])) || (isset($build['cc']) && in_array($followers_url, $build['cc']))) {
            $return = true;
        }

        if (!$return && $actor_url && ((isset($build['to']) && in_array($actor_url, $build['to'])) || (isset($build['cc']) && in_array($actor_url, $build['cc'])))) {
            $return = true;
        }

        return $return;
    }

    /**
     * Unpublishes follow/accept activities related to a given actor.
     *
     * When a remote actor can no longer be resolved (404 Gone, 404 Not Found,
     * timeout, certificate error), the follow and accept activities pointing to
     * or from that actor are unpublished so the social graph stays consistent.
     *
     * @param string $actor The actor URL that could not be resolved.
     * @return void
     */
    protected function unpublishFollowsAndAcceptsByActor(string $actor)
    {
        $types = ['Follow', 'Join', 'Accept'];

        // Activities where this actor is the object (we followed/accepted them).
        $activities = elgg_call(ELGG_IGNORE_ACCESS, function () use ($actor, $types) {
            return elgg_get_entities([
                'type' => 'object',
                'subtype' => ActivityPubActivity::SUBTYPE,
                'metadata_name_value_pairs' => [
                    [
                        'name' => 'collection',
                        'value' => ActivityPubActivity::OUTBOX,
                    ],
                    [
                        'name' => 'activity_type',
                        'value' => $types,
                    ],
                    [
                        'name' => 'activity_object',
                        'value' => $actor,
                    ],
                ],
                'limit' => false,
                'batch' => true,
                'batch_size' => 50,
                'batch_inc_offset' => false,
            ]);
        });

        foreach ($activities as $activity) {
            $activity->setMetadata('status', 0);
            $activity->save();

            if (elgg()->activityPubLogger->isEnabled('inbox')) {
                elgg()->activityPubLogger->log("Unpublished follow/accept activity {$activity->guid} after actor $actor could not be resolved.");
            }
        }

        // Activities where this actor is the actor (they followed/accepted us).
        $activities = elgg_call(ELGG_IGNORE_ACCESS, function () use ($actor, $types) {
            return elgg_get_entities([
                'type' => 'object',
                'subtype' => ActivityPubActivity::SUBTYPE,
                'metadata_name_value_pairs' => [
                    [
                        'name' => 'collection',
                        'value' => ActivityPubActivity::OUTBOX,
                    ],
                    [
                        'name' => 'activity_type',
                        'value' => $types,
                    ],
                    [
                        'name' => 'actor',
                        'value' => $actor,
                    ],
                ],
                'limit' => false,
                'batch' => true,
                'batch_size' => 50,
                'batch_inc_offset' => false,
            ]);
        });

        foreach ($activities as $activity) {
            $activity->setMetadata('status', 0);
            $activity->save();

            if (elgg()->activityPubLogger->isEnabled('inbox')) {
                elgg()->activityPubLogger->log("Unpublished follow/accept activity {$activity->guid} after actor $actor could not be resolved.");
            }
        }
    }

    /**
     * Derives the actor URL from a personal inbox URL.
     *
     * Strips common inbox path suffixes (/inbox, /shared-inbox) from the inbox
     * URL to recover the actor URL. Returns NULL for shared inboxes or when the
     * actor cannot be derived reliably.
     *
     * @param string $inbox The inbox URL.
     * @return string|null
     */
    protected function deriveActorFromInbox(string $inbox)
    {
        $parsed = parse_url($inbox);
        if (!isset($parsed['path'])) {
            return null;
        }

        $path = $parsed['path'];

        // Personal inbox: {actor}/inbox
        if (str_ends_with($path, '/inbox')) {
            $actor_path = substr($path, 0, -strlen('/inbox'));
            if ($actor_path !== '' && $actor_path !== '/') {
                return (isset($parsed['scheme']) ? $parsed['scheme'] : 'https') . '://' . $parsed['host'] . $actor_path;
            }
            return null;
        }

        // Shared inbox: cannot derive a single actor.
        if (str_ends_with($path, '/shared-inbox') || $path === '/inbox') {
            return null;
        }

        return null;
    }
}
