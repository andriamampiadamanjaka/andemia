<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactMessageController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'fullName' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'section' => ['nullable', 'string', 'max:255'],
            'pack' => ['nullable', 'string', 'max:255'],
            'numberOfPeople' => ['nullable', 'integer', 'min:1'],
            'arrivalDate' => ['nullable', 'date'],
            'message' => ['required', 'string'],
            'agreeToTerms' => ['accepted'],
        ]);

        $message = ContactMessage::query()->create([
            'full_name' => $data['fullName'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'section' => $data['section'] ?? null,
            'pack' => $data['pack'] ?? null,
            'number_of_people' => $data['numberOfPeople'] ?? null,
            'arrival_date' => $data['arrivalDate'] ?? null,
            'message' => $data['message'],
            'agree_to_terms' => true,
        ]);

        try {
            Mail::raw($this->emailBody($message), function ($mail) use ($message): void {
                $mail->to(config('mail.from.address'))
                    ->replyTo($message->email, $message->full_name)
                    ->subject('Nouvelle demande Andemia - '.$message->full_name);
            });
        } catch (\Throwable $exception) {
            Log::warning('Contact message email could not be sent.', [
                'contact_message_id' => $message->id,
                'error' => $exception->getMessage(),
            ]);
        }

        return response()->json(['ok' => true]);
    }

    private function emailBody(ContactMessage $message): string
    {
        return collect([
            'Nouvelle demande de contact Andemia',
            '',
            'Nom: '.$message->full_name,
            'Email: '.$message->email,
            'Telephone: '.$message->phone,
            'Section: '.($message->section ?: '-'),
            'Pack: '.($message->pack ?: '-'),
            'Nombre de personnes: '.($message->number_of_people ?: '-'),
            'Date d arrivee: '.($message->arrival_date?->format('Y-m-d') ?: '-'),
            '',
            'Message:',
            $message->message,
        ])->join("\n");
    }
}
