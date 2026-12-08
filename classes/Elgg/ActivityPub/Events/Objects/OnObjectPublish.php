<?php

/**
 * ActivityPub
 * @author Nikolai Shcherbin
 * @license GNU Affero General Public License version 3
 * @copyright (c) Nikolai Shcherbin 2024
 * @link https://wzm.me
**/

namespace Elgg\ActivityPub\Events\Objects;

use Elgg\ActivityPub\Entity\ActivityPubActivity;

class OnObjectPublish
{
    public function __invoke(\Elgg\Event $event)
    {
        $entity = $event->getObject();

        if (!$entity instanceof \ElggObject) {
            return;
        }

        if ((bool) $entity->scheduling_prevent && $entity->published_status !== 'published') {
            return;
        }

        $subtypes = elgg()->activityPubUtility->getDynamicSubTypes();

        if (!(bool) elgg_get_plugin_setting("can_activitypub:object:$entity->subtype", 'activitypub') && !in_array($entity->subtype, $subtypes)) {
            return;
        }

        $activity = get_entity((int) $entity->activity_reference);
        if (!$activity instanceof ActivityPubActivity) {
            return;
        }

        $activity->setMetadata('status', 1);

        if (!$activity->save()) {
            if (elgg()->activityPubLogger->isEnabled('inbox')) {
                elgg()->activityPubLogger->log(elgg_echo('activitypub:activitypub_activity:save:error', ['Event: OnObjectPublish, Object GUID: ' . (int) $entity->guid]));
            }
        }
    }
}
