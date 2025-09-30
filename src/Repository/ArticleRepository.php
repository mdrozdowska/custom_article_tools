<?php
namespace Drupal\custom_article_tools\Repository;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Tests\Core\StackMiddleware\FalseContentResponse;

class ArticleRepository {

  /**
   * @var \Drupal\Core\Entity\EntityTypeManagerInterface
   */
  private $entityTypeManager;

  public function __construct(EntityTypeManagerInterface $entityTypeManager) {
    $this->entityTypeManager = $entityTypeManager;
  }

  public function getArticlesPromotedTonewsletter(){
    $nodeStorage = $this->entityTypeManager->getStorage('node');
    $query = $nodeStorage->getQuery();
    $query->condition('type', 'article');
    $query->condition('field_promote_newsletter', 1);
    $query->accessCheck(FALSE);

    $result = $query->execute();
    $nodes = $nodeStorage->loadMultiple($result);

    return $nodes;
  }

}
