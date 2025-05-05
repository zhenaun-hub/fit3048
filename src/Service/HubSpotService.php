<?php
// src/Service/HubSpotService.php
namespace App\Service;

use HubSpot\Factory;
use Cake\Log\Log;
use Cake\Core\Configure;

class HubSpotService
{
    private $client;

    public function __construct()
    {
        $token = Configure::read('Hubspot.token');
        $this->client = Factory::createWithAccessToken($token);
    }

    /**
     * Send the draft quote to HubSpot.
     * Creates/updates a Contact and a Custom Object called "Quote" (or use Deals).
     */
    public function sendDraftQuote(array $payload): bool
    {
        try {
// 1.  upsert Contact  --------------------------------------------
            $contactProps = [
                'email'      => $payload['customer']['customer_email'] ?? null,
                'firstname'  => $payload['customer']['customer_first_name'],
                'lastname'   => $payload['customer']['customer_last_name'],
                'phone'      => $payload['customer']['customer_contact_number'] ?? null,
            ];
            $contact = $this->client->crm()->contacts()->basicApi()
                ->create(['properties' => $contactProps]);

// 2.  create a "deal" or custom object to hold the quote ---------
            $quoteProps = [
                'event_type'       => $payload['event']['type'],
                'event_date'       => $payload['eventDetails']['date_of_event'],
                'event_suburb'     => $payload['eventDetails']['event_suburb'],
                'guests'           => $payload['eventDetails']['number_of_guest'],
                'duration_hours'   => $payload['eventDetails']['duration'],
                'quote_status'     => 'draft',
            ];
            $deal = $this->client->crm()->deals()->basicApi()
                ->create(['properties' => $quoteProps]);

// 3.  associate contact ⇄ deal -----------------------------------
            $this->client->crm()->associations()
                ->batchApi()
                ->create('contact', 'deal', [[
                    'from' => ['id' => $contact->getId()],
                    'to'   => ['id' => $deal->getId()],
                    'type' => 'contact_to_deal'
                ]]);

            return true;
        } catch (\Throwable $e) {
            Log::error('HubSpot sync failed: ' . $e->getMessage());
            return false;
        }
    }
}
