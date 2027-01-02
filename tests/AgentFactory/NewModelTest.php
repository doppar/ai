<?php

namespace Doppar\AI\Tests\AgentFactory;

use Doppar\AI\AgentFactory\Agent\Claude;
use Doppar\AI\AgentFactory\Agent\Gemini;
use Doppar\AI\AgentFactory\Agent\OpenAI;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\AI\Platform\Bridge\Anthropic\Claude as ClaudeModel;
use Symfony\AI\Platform\Bridge\Gemini\Embeddings as GeminiEmbeddings;
use Symfony\AI\Platform\Bridge\Gemini\Gemini as GeminiModel;
use Symfony\AI\Platform\Bridge\OpenAi\Embeddings as OpenAIEmbeddings;
use Symfony\AI\Platform\Bridge\OpenAi\Gpt;
use Symfony\AI\Platform\Capability;
use Symfony\AI\Platform\Model;
use Symfony\AI\Platform\PlatformInterface;

class NewModelTest extends TestCase
{
    #[DataProvider('models')]
    public function testAModelDoesNotHaveToBeInTheCatalog(string $agent, string $model, string $class): void
    {
        $this->assertInstanceOf($class, $this->modelOf($agent, $model));
    }

    public static function models(): array
    {
        return [
            'new Claude' => [Claude::class, 'claude-from-the-future', ClaudeModel::class],
            'known Claude' => [Claude::class, 'claude-opus-4-1', ClaudeModel::class],
            'new GPT' => [OpenAI::class, 'gpt-from-the-future', Gpt::class],
            'tuned GPT' => [OpenAI::class, 'ft:gpt-4.1-mini:company::id', Gpt::class],
            'known GPT' => [OpenAI::class, 'gpt-4.1-mini', Gpt::class],
            'new OpenAI embeddings' => [OpenAI::class, 'text-embedding-9', OpenAIEmbeddings::class],
            'new Gemini' => [Gemini::class, 'gemini-from-the-future', GeminiModel::class],
            'known Gemini' => [Gemini::class, 'gemini-2.5-flash', GeminiModel::class],
            'new Gemini embeddings' => [Gemini::class, 'gemini-embedding-9', GeminiEmbeddings::class],
        ];
    }

    public function testANewModelKeepsItsNameAndCanDoWhatChatModelsDo(): void
    {
        $model = $this->modelOf(Gemini::class, 'gemini-from-the-future?temperature=0.5');

        $this->assertSame('gemini-from-the-future', $model->getName());
        $this->assertSame(['temperature' => 0.5], $model->getOptions());
        $this->assertTrue($model->supports(Capability::OUTPUT_STREAMING));
        $this->assertTrue($model->supports(Capability::OUTPUT_STRUCTURED));
        $this->assertTrue($model->supports(Capability::TOOL_CALLING));
    }

    private function modelOf(string $agent, string $model): Model
    {
        $platform = (new \ReflectionMethod($agent, 'getPlatform'))->invoke($agent::create('sk-test', $model));
        $this->assertInstanceOf(PlatformInterface::class, $platform);

        return $platform->getModelCatalog()->getModel($model);
    }
}
