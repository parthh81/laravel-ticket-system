<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    /**
     * Display a listing of the tickets.
     */
    public function index()
    {
        // Fetch tickets, ordered by newest first, with pagination
        $tickets = Ticket::latest()->paginate(10);
        
        return view('tickets.index', compact('tickets'));
    }

    /**
     * Show the form for creating a new ticket.
     */
    public function create()
    {
        return view('tickets.create');
    }

    /**
     * Store a newly created ticket in the database.
     */
    public function store(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'category'    => 'nullable|string|max:100',
            'priority'    => 'required|in:low,medium,high',
        ]);

        // Automatically assign the ticket to the logged-in user and set default status
        $validatedData['user_id'] = Auth::id();
        $validatedData['status']  = 'open';

        Ticket::create($validatedData);

        return redirect()->route('tickets.index')
                         ->with('success', 'Ticket created successfully.');
    }

    /**
     * Display the specific ticket details.
     */
    public function show(Ticket $ticket)
    {
        return view('tickets.show', compact('ticket'));
    }

    /**
     * Show the form for editing a specific ticket.
     */
    public function edit(Ticket $ticket)
    {
        return view('tickets.edit', compact('ticket'));
    }

    /**
     * Update the ticket in the database.
     */
    public function update(Request $request, Ticket $ticket)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'priority'    => 'required|in:low,medium,high',
            'status'      => 'required|in:open,in_progress,resolved,closed',
        ]);

        $ticket->update($validatedData);

        return redirect()->route('tickets.show', $ticket->id)
                         ->with('success', 'Ticket updated successfully.');
    }

    /**
     * Delete the ticket from the database.
     */
    public function destroy(Ticket $ticket)
    {
        $ticket->delete();

        return redirect()->route('tickets.index')
                         ->with('success', 'Ticket deleted successfully.');
    }

    /**
     * Update only the status of a specific ticket.
     */
    public function updateStatus(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            // Adjust these statuses to match your database ENUMs
            'status' => 'required|in:open,pending,resolved,closed', 
        ]);

        $ticket->update(['status' => $validated['status']]);

        // Redirect back to the same page with a success message
        return back()->with('success', 'Ticket status updated successfully.');
    }
}