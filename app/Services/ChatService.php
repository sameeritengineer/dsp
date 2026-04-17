<?php

namespace App\Services;

use App\Models\Client as ClientModel;
use App\Models\Lead;
use Illuminate\Support\Facades\Log;

class ChatService
{
    protected ?\OpenAI\Client $openai;

    public function __construct(?\OpenAI\Client $openaiClient = null)
    {
        $this->openai = $openaiClient;
    }

    /**
     * Process a chat message and return AI response.
     *
     * @param string $apiKey
     * @param string $message
     * @return array
     */
    public function processChat(string $apiKey, string $message): array
    {
        try {
            // Check if OpenAI package is installed
            if (!class_exists('OpenAI\Client')) {
                return ['error' => 'OpenAI package is not installed. Run: composer require openai-php/client'];
            }

            // Check if OpenAI API key is configured
            if (!config('services.openai.api_key') || config('services.openai.api_key') === 'sk-your-actual-api-key-here') {
                return ['error' => 'OpenAI API key is not configured. Please set OPENAI_API_KEY in your .env file.'];
            }

            // Find client by API key
            $client = ClientModel::where('api_key', $apiKey)->first();
            if (!$client) {
                return ['error' => 'Invalid API key'];
            }

            // Load client FAQs
            $faqs = $client->faqs;

            // Convert FAQs to text block
            $faqsText = $this->formatFaqs($faqs);

            // Generate system prompt
            $systemPrompt = $this->generateSystemPrompt($client, $faqsText);

            // Ensure OpenAI client is available before calling the API
            if (! $this->openai) {
                return ['error' => 'OpenAI client is not available. Ensure openai-php/client is installed and the OpenAI client binding is registered.'];
            }

            // Call OpenAI API
            $response = $this->callOpenAI($systemPrompt, $message);

            // Detect phone number
            $phone = $this->detectPhoneNumber($message);
            if ($phone) {
                $this->storeLead($client->id, $phone, $message);
            }

            return ['response' => $response];

        } catch (\Exception $e) {
            Log::error('ChatService error: ' . $e->getMessage());
            return ['error' => 'An error occurred while processing the chat'];
        }
    }

    /**
     * Format FAQs into a readable text block.
     *
     * @param \Illuminate\Database\Eloquent\Collection $faqs
     * @return string
     */
    private function formatFaqs($faqs): string
    {
        if ($faqs->isEmpty()) {
            return 'No FAQs available.';
        }

        $text = "Frequently Asked Questions:\n\n";
        foreach ($faqs as $faq) {
            $text .= "Q: {$faq->question}\nA: {$faq->answer}\n\n";
        }
        return $text;
    }

    /**
     * Generate dynamic AI system prompt.
     *
     * @param ClientModel $client
     * @param string $faqsText
     * @return string
     */
    private function generateSystemPrompt(ClientModel $client, string $faqsText): string
    {
        return "You are a helpful chatbot for {$client->name}, a company specializing in {$client->niche}. " .
               "Use the following FAQs to answer user questions accurately. If the question is not covered, provide a general helpful response. " .
               "Be friendly and professional.\n\n{$faqsText}";
    }

    /**
     * Call OpenAI API to get response.
     *
     * @param string $systemPrompt
     * @param string $userMessage
     * @return string
     */
    private function callOpenAI(string $systemPrompt, string $userMessage): string
    {
        if (! $this->openai) {
            throw new \RuntimeException('OpenAI client is not available. Ensure the openai-php client package is installed and registered.');
        }

        try {
            $result = $this->openai->chat()->create([
                'model' => 'gpt-4o-mini',
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $userMessage],
                ],
                'max_tokens' => 200,
                'temperature' => 0.7,
            ]);

            $reply = $result->choices[0]->message->content;

        } catch (\Exception $e) {
            \Log::error('OpenAI Error: ' . $e->getMessage());

            $reply = "Sorry, something went wrong. Please try again.";
        }

        return $result->choices[0]->message->content ?? 'Sorry, I could not generate a response.';
    }

    /**
     * Detect phone number in message using regex.
     *
     * @param string $message
     * @return string|null
     */
    private function detectPhoneNumber(string $message): ?string
    {
        // Simple regex for phone numbers (adjust as needed)
        $pattern = '/\b\d{10,15}\b/';
        if (preg_match($pattern, $message, $matches)) {
            return $matches[0];
        }
        return null;
    }

    /**
     * Store lead if phone number detected.
     *
     * @param int $clientId
     * @param string $phone
     * @param string $message
     */
    private function storeLead(int $clientId, string $phone, string $message): void
    {
        Lead::create([
            'client_id' => $clientId,
            'phone' => $phone,
            'message' => $message,
            'source' => 'chatbot',
        ]);
    }
}