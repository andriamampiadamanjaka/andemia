<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Prospection;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ProspectionController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Prospections/Index', [
            'prospections' => Prospection::query()
                ->latest()
                ->get(),
        ]);
    }

    public function storeFromMessage(ContactMessage $message): RedirectResponse
    {
        $prospection = Prospection::query()->firstOrCreate(
            ['contact_message_id' => $message->id],
            [
                'full_name' => $message->full_name,
                'email' => $message->email,
                'phone' => $message->phone,
                'section' => $message->section,
                'pack' => $message->pack,
                'number_of_people' => $message->number_of_people,
                'arrival_date' => $message->arrival_date,
                'message' => $message->message,
            ]
        );

        if (! $message->read_at) {
            $message->update(['read_at' => now()]);
        }

        return redirect()
            ->route('admin.prospections.index')
            ->with('success', 'Message transforme en prospection.');
    }

    public function toggleContacted(Prospection $prospection): RedirectResponse
    {
        $isContacted = ! $prospection->has_been_contacted;

        $prospection->update([
            'has_been_contacted' => $isContacted,
            'contacted_at' => $isContacted ? now() : null,
        ]);

        return redirect()->route('admin.prospections.index')->with('success', 'Statut mis a jour.');
    }

    public function destroy(Prospection $prospection): RedirectResponse
    {
        $prospection->delete();

        return redirect()->route('admin.prospections.index')->with('success', 'Prospection supprimee.');
    }
}
