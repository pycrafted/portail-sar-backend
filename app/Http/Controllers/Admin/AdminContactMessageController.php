<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class AdminContactMessageController extends Controller
{
    public function index()
    {
        $messages = ContactMessage::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.contact-messages', compact('messages'));
    }

    public function show($id)
    {
        $message = ContactMessage::findOrFail($id);

        // Marquer automatiquement comme lu à la première ouverture
        if ($message->status === 'new') {
            $message->update(['status' => 'read']);
        }

        return view('admin.contact-message-detail', compact('message'));
    }

    public function updateStatus(Request $request, $id)
    {
        $message = ContactMessage::findOrFail($id);

        $request->validate([
            'status'      => 'required|in:new,read,replied,archived',
            'admin_notes' => 'nullable|string',
        ]);

        $message->update([
            'status'      => $request->input('status'),
            'admin_notes' => $request->input('admin_notes'),
        ]);

        return redirect()->route('admin.contact-messages.show', $id)
            ->with('success', 'Statut mis à jour avec succès.');
    }

    public function destroy($id)
    {
        ContactMessage::findOrFail($id)->delete();

        return redirect()->route('admin.contact-messages.index')
            ->with('success', 'Message supprimé.');
    }
}
