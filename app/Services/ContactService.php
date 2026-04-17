<?php

namespace App\Services;

use App\Models\Contact;
use App\Models\Campaign;

class ContactService
{
    /**
     * Obtener todos los contactos.
     */
    public function getContacts()
    {
        return Contact::orderBy('name')->get();
    }

    /**
     * Crear contacto.
     */
    public function createContact(array $data)
    {
        return Contact::create($data);
    }

    /**
     * Actualizar contacto.
     */
    public function updateContact(Contact $contact, array $data)
    {
        $contact->update($data);
        return $contact;
    }

    /**
     * Eliminar contacto.
     */
    public function deleteContact(Contact $contact)
    {
        $contact->delete();
        return true;
    }

    /**
     * Asociar contacto a campaña.
     */
    public function linkContact(Campaign $campaign, Contact $contact)
    {
        $campaign->contacts()->syncWithoutDetaching([$contact->id]);
        return true;
    }

    /**
     * Desasociar contacto de campaña.
     */
    public function unlinkContact(Campaign $campaign, Contact $contact)
    {
        $campaign->contacts()->detach($contact->id);
        return true;
    }
}
