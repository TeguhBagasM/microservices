<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class QuoteService
{
    protected $client;
    protected $baseUrl;

    public function __construct()
    {
        $this->client = new Client();
        $this->baseUrl = env('API_BASE_URL', 'http://localhost:3000/api');
    }

    public function getAllQuotes()
    {
        try {
            $response = $this->client->get($this->baseUrl . '/quotes');
            return json_decode($response->getBody(), true);
        } catch (RequestException $e) {
            return [
                'success' => false,
                'message' => 'Error fetching quotes: ' . $e->getMessage()
            ];
        }
    }

    public function getQuoteById($id)
    {
        try {
            $response = $this->client->get($this->baseUrl . '/quotes/' . $id);
            return json_decode($response->getBody(), true);
        } catch (RequestException $e) {
            return [
                'success' => false,
                'message' => 'Error fetching quote: ' . $e->getMessage()
            ];
        }
    }

    public function createQuote($data)
    {
        try {
            $response = $this->client->post($this->baseUrl . '/quotes', [
                'json' => $data
            ]);
            return json_decode($response->getBody(), true);
        } catch (RequestException $e) {
            return [
                'success' => false,
                'message' => 'Error creating quote: ' . $e->getMessage()
            ];
        }
    }

    public function updateQuote($id, $data)
    {
        try {
            $response = $this->client->put($this->baseUrl . '/quotes/' . $id, [
                'json' => $data
            ]);
            return json_decode($response->getBody(), true);
        } catch (RequestException $e) {
            return [
                'success' => false,
                'message' => 'Error updating quote: ' . $e->getMessage()
            ];
        }
    }

    public function deleteQuote($id)
    {
        try {
            $response = $this->client->delete($this->baseUrl . '/quotes/' . $id);
            return json_decode($response->getBody(), true);
        } catch (RequestException $e) {
            return [
                'success' => false,
                'message' => 'Error deleting quote: ' . $e->getMessage()
            ];
        }
    }
}
