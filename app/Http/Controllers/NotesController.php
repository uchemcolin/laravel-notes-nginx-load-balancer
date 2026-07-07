<?php

/**
 * Notes Controller
 * 
 * Handles all CRUD (Create, Read, Update, Delete) operations for user notes.
 * All methods are protected by authentication middleware to ensure only
 * logged-in users can access their notes.
 * 
 * @package App\Http\Controllers
 * @author Your Name
 * @version 1.0.0
 */

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotesController extends Controller
{
    /**
     * Constructor - Apply authentication middleware to all controller methods
     * 
     * This ensures that every action in this controller requires the user
     * to be logged in. If a guest tries to access any notes route, they
     * will be redirected to the login page.
     * 
     * Alternative approach: Could also apply middleware in routes file:
     * Route::resource('notes', NotesController::class)->middleware('auth');
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the user's notes
     * 
     * Retrieves all notes belonging to the currently authenticated user,
     * ordered by creation date (newest first), and displays them in the index view.
     * 
     * @return \Illuminate\View\View Returns the notes index view with the notes collection
     * 
     * Security: Uses Auth::user()->notes() which automatically filters notes
     * by the authenticated user's ID, ensuring data isolation between users.
     * 
     * Performance: Consider pagination for users with many notes:
     * $notes = Auth::user()->notes()->orderBy('created_at', 'desc')->paginate(15);
     */
    public function index()
    {
        $notes = Auth::user()->notes()->orderBy('created_at', 'desc')->get();
        return view('notes.index', compact('notes'));
    }

    /**
     * Show the form for creating a new note
     * 
     * Displays a form where users can input the title and body content
     * for a new note. The form will submit to the store() method.
     * 
     * @return \Illuminate\View\View Returns the note creation view
     * 
     * Note: This method doesn't require any data fetching since it only
     * displays an empty form.
     */
    public function create()
    {
        return view('notes.create');
    }

    /**
     * Store a newly created note in the database
     * 
     * Processes the form submission from the create() method.
     * Validates the input, creates a new note for the authenticated user,
     * and redirects with a success message.
     * 
     * @param Request $request The HTTP request containing form data
     * @return \Illuminate\Http\RedirectResponse Redirects to notes index with status message
     * 
     * Validation Rules:
     * - title: Required, string, maximum 255 characters
     * - body: Required, string (no length limit to accommodate long notes)
     * 
     * Security:
     * - Uses Laravel's built-in validation to sanitize input
     * - Creates note through user relationship to ensure proper ownership
     * - CSRF protection is handled automatically by Laravel
     * 
     * @throws \Illuminate\Validation\ValidationException If validation fails
     */
    public function store(Request $request)
    {
        // Validate the incoming request data
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
        ]);

        // Create the note through the user relationship
        // This automatically sets the user_id field
        Auth::user()->notes()->create($validated);

        // Redirect with success message
        return redirect()->route('notes.index')
            ->with('success', 'Note created successfully!');
    }

    /**
     * Display a specific note
     * 
     * Shows the details of a single note to the authenticated user.
     * Uses policy authorization to ensure the user can view this note.
     * 
     * @param Note $note The note model instance (route model binding)
     * @return \Illuminate\View\View Returns the note detail view
     * 
     * Security:
     * - Uses route model binding for automatic note retrieval
     * - Authorizes the 'view' action via NotePolicy
     * - Throws 403 if user doesn't own the note
     * 
     * @throws \Illuminate\Auth\Access\AuthorizationException If user is not authorized
     */
    public function show(Note $note)
    {
        $this->authorize('view', $note);
        return view('notes.show', compact('note'));
    }

    /**
     * Show the form for editing a note
     * 
     * Displays an edit form with the note's current data pre-filled.
     * Uses authorization to prevent editing another user's notes.
     * 
     * @param Note $note The note model instance (route model binding)
     * @return \Illuminate\View\View Returns the note edit view
     * 
     * Security:
     * - Authorizes the 'update' action via NotePolicy
     * - Prevents unauthorized users from accessing the edit form
     * 
     * @throws \Illuminate\Auth\Access\AuthorizationException If user is not authorized
     */
    public function edit(Note $note)
    {
        $this->authorize('update', $note);
        return view('notes.edit', compact('note'));
    }

    /**
     * Update an existing note
     * 
     * Processes the form submission from the edit() method.
     * Validates the input, updates the note with new data,
     * and redirects with a success message.
     * 
     * @param Request $request The HTTP request containing updated form data
     * @param Note $note The note model instance (route model binding)
     * @return \Illuminate\Http\RedirectResponse Redirects to notes index with status message
     * 
     * Validation Rules:
     * - title: Required, string, maximum 255 characters
     * - body: Required, string
     * 
     * Security:
     * - Authorizes the 'update' action before processing
     * - Validation protects against malicious input
     * - Uses mass assignment protection via fillable/guarded in Note model
     * 
     * @throws \Illuminate\Validation\ValidationException If validation fails
     * @throws \Illuminate\Auth\Access\AuthorizationException If user is not authorized
     */
    public function update(Request $request, Note $note)
    {
        // Verify the user is authorized to update this note
        $this->authorize('update', $note);

        // Validate the incoming request data
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
        ]);

        // Update the note with validated data
        $note->update($validated);

        // Redirect with success message
        return redirect()->route('notes.index')
            ->with('success', 'Note updated successfully!');
    }

    /**
     * Delete a note
     * 
     * Permanently removes a note from the database.
     * Authorization ensures users can only delete their own notes.
     * 
     * @param Note $note The note model instance (route model binding)
     * @return \Illuminate\Http\RedirectResponse Redirects to notes index with status message
     * 
     * Security:
     * - Authorizes the 'delete' action via NotePolicy
     * - Prevents unauthorized deletion attempts
     * 
     * Consideration: For soft deletes, use $note->delete() which will
     * set the deleted_at timestamp if using SoftDeletes trait.
     * 
     * @throws \Illuminate\Auth\Access\AuthorizationException If user is not authorized
     */
    public function destroy(Note $note)
    {
        // Verify the user is authorized to delete this note
        $this->authorize('delete', $note);
        
        // Delete the note
        $note->delete();

        // Redirect with success message
        return redirect()->route('notes.index')
            ->with('success', 'Note deleted successfully!');
    }
}