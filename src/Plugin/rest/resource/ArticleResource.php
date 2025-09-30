<?php
namespace Drupal\custom_article_tools\Plugin\rest\resource;

use Drupal\custom_article_tools\Repository\ArticleRepository;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\rest\Attribute\RestResource;
use Drupal\rest\Plugin\ResourceBase;
use Drupal\rest\ResourceResponse;
use Psr\Log\LoggerInterface;

/**
 * Provides a Article Resource.
 */
#[RestResource(
  id: "article_resource",
  label: new TranslatableMarkup("Article Resource"),
  uri_paths: [
    "canonical" => "/api/articles/promoted",
  ]
)]
class ArticleResource extends ResourceBase {

  private ArticleRepository $articleRepository;

  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->getParameter('serializer.formats'),
      $container->get('logger.factory')->get('rest'),
      $container->get('custom_article_tools.repository')
    );
  }

  public function __construct(array $configuration, $plugin_id, $plugin_definition, array $serializer_formats, LoggerInterface $logger, ArticleRepository $repository) {
    parent::__construct($configuration, $plugin_id, $plugin_definition, $serializer_formats, $logger);
    $this->articleRepository = $repository;

  }

  /**
   * Responds to entity GET requests.
   * @return \Drupal\rest\ResourceResponse
   */
  public function get() {
    $nodes = $this->articleRepository->getArticlesPromotedTonewsletter();
    $result = [];
    foreach ($nodes as $node) {
      $result[] = [
        'title' => $node->getTitle(),
        'id' => $node->id(),
        'created' => $node->getCreatedTime(),
      ];
    }
    return new ResourceResponse($result);
  }
}
