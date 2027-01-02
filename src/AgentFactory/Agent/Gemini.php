<?php

namespace Doppar\AI\AgentFactory\Agent;

use Symfony\AI\Platform\Platform;
use Symfony\AI\Platform\Bridge\Gemini\Gemini as GeminiModel;
use Symfony\AI\Platform\Bridge\Gemini\Embeddings;
use Symfony\AI\Platform\Bridge\Gemini\ModelCatalog;
use Symfony\AI\Platform\Bridge\Gemini\PlatformFactory;
use Symfony\Contracts\EventDispatcher\EventDispatcherInterface;

class Gemini extends AbstractAgent
{
    /**
     * @param string $key
     * @param non-empty-string $model
     * @param array<string, mixed> $config
     * @param EventDispatcherInterface $eventDispatcher
     * @return Platform
     */
    protected function buildPlatform(
        string $key,
        string $model,
        array $config,
        EventDispatcherInterface $eventDispatcher
    ): Platform {
        return PlatformFactory::create(
            apiKey: $key,
            modelCatalog: new ModelCatalog($this->describeNewModel(new ModelCatalog(), $model, GeminiModel::class, Embeddings::class)),
            eventDispatcher: $eventDispatcher,
        );
    }
}
