<?php
declare(strict_types=1);

namespace App\Controller\Component;

use Cake\Controller\Component;
use Cake\Core\Configure;
use Cake\Http\Client;

class HubspotComponent extends Component
{
    public function sendQuoteToHubspot(array $contactData, array $dealData): void
    {
        $http = new Client();
        $token = Configure::read('Hubspot.accessToken');
        $headers = [
            'Authorization' => "Bearer {$token}",
            'Content-Type' => 'application/json'
        ];

        // 1. Create or update contact (using email as unique identifier)
        $contactResponse = $http->post(
            'https://api.hubapi.com/crm/v3/objects/contacts',
            json_encode(['properties' => $contactData]),
            ['headers' => $headers]
        );

        if ($contactResponse->getStatusCode() >= 400) {
            throw new \Exception('Failed to create contact in HubSpot.');
        }

        $contactId = json_decode((string)$contactResponse->getBody(), true)['id'];

        // 2. Create deal
        $dealResponse = $http->post(
            'https://api.hubapi.com/crm/v3/objects/deals',
            json_encode(['properties' => $dealData]),
            ['headers' => $headers]
        );

        if ($dealResponse->getStatusCode() >= 400) {
            throw new \Exception('Failed to create deal in HubSpot.');
        }

        $dealId = json_decode((string)$dealResponse->getBody(), true)['id'];

        // 3. Associate deal with contact
        $http->put(
            "https://api.hubapi.com/crm/v3/objects/deals/{$dealId}/associations/contacts/{$contactId}/deal_to_contact",
            null,
            ['headers' => $headers]
        );
    }
}
