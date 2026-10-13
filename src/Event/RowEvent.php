<?php

declare(strict_types=1);

namespace Survos\BingNewsBundle\Event;

use BingNewsSearch\Structs\News;
use Symfony\Contracts\EventDispatcher\Event;

final class RowEvent extends Event
{
    public const string PRE_ITERATE = 'pre_load';
    public const string LOAD = 'load';
    public const string POST_LOAD = 'post_load';

    public function __construct(
        private ?News $entity = null,
        public int|string|null $key = null, // the pk
        public ?int $index = null, // numeric index so callback can stop after a limit or show progress
        public ?int $total = null, // so we can act on the first or last row, add a progressBar, etc.
        public ?string $type = self::LOAD, // defaults to regular row load
        public ?string $action = null,
        public ?string $searchTerm = null,
        public array $context = [],
    ) {
        if ($type) {
            assert(in_array($type, [self::PRE_ITERATE, self::LOAD, self::POST_LOAD]));
        }
        if ($this->action) {
            assert(class_exists($this->action));
        }
    }

    public function getEntity(): ?object
    {
        return $this->entity;
    }

    public function isPreLoad(): bool
    {
        return self::PRE_ITERATE === $this->type;
    }

    public function isRowLoad(): bool
    {
        return self::LOAD === $this->type;
    }

    public function isPostLoad(): bool
    {
        return self::POST_LOAD === $this->type;
    }
}
