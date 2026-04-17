<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Campaign;
use App\Services\ContactService;
use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Http\Resources\ContactResource;

class ContactController extends Controller
{
    protected $service;

    public function __construct(ContactService $service)
    {
        $this->service = $service;
    }

    /**
     * GET /contacts
     */
    public function index()
    {
        return ContactResource::collection(
            $this->service->getContacts()
        );
    }

    /**
     * POST /contacts
     */
    public function store(StoreContactRequest $request)
    {
        $contact = $this->service->createContact($request->validated());
        return new ContactResource($contact);
    }

    /**
     * GET /contacts/{contact}
     */
    public function show(Contact $contact)
    {
        return new ContactResource($contact);
    }

    /**
     * PUT /contacts/{contact}
     */
    public function update(UpdateContactRequest $request, Contact $contact)
    {
        $updated = $this->service->updateContact($contact, $request->validated());
        return new ContactResource($updated);
    }

    /**
     * DELETE /contacts/{contact}
     */
    public function destroy(Contact $contact)
    {
        $this->service->deleteContact($contact);

        return response()->json([
            'message' => 'Contact deleted'
        ]);
    }

    /**
     * POST /campaigns/{campaign}/contacts/{contact}
     */
    public function link(Campaign $campaign, Contact $contact)
    {
        $this->service->linkContact($campaign, $contact);

        return response()->json([
            'message' => 'Contact linked to campaign'
        ]);
    }

    /**
     * DELETE /campaigns/{campaign}/contacts/{contact}
     */
    public function unlink(Campaign $campaign, Contact $contact)
    {
        $this->service->unlinkContact($campaign, $contact);

        return response()->json([
            'message' => 'Contact unlinked from campaign'
        ]);
    }
}
