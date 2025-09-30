<?php

namespace Drupal\custom_article_tools\EventSubscriber;

use Drupal\Core\Logger\LoggerChannelFactoryInterface;
use Drupal\Core\Logger\LoggerChannelInterface;
use Drupal\entity_events\Event\EntityEvent;
use Drupal\entity_events\EventSubscriber\EntityEventInsertSubscriber;
use Drupal\node\Entity\Node;


class ArticleInsertSubscriber extends EntityEventInsertSubscriber {

  /**
   * @var \Drupal\Core\Logger\LoggerChannelInterface
   */
  private LoggerChannelInterface $logger;

  /**
   * @param \Drupal\Core\Logger\LoggerChannelFactoryInterface $logger
   */
  public function __construct(LoggerChannelFactoryInterface $logger) {
    $this->logger = $logger->get('custom_article_tools');
  }

  /**
   * @inheritDoc
   */
  public function onEntityInsert(EntityEvent $event): void {
    $entity = $event->getEntity();
    if ($entity instanceof Node &&  $entity->getType() == 'article') {
      $this->logger->info('New article was created: '.$entity->getTitle() . 'ID: '. $entity->id());
    }
  }

}
