<?php

/**
 * Note Policy
 * 
 * Defines authorization rules for Note model operations.
 * Implements Laravel's authorization system to ensure users can only
 * perform actions on notes they own. This policy is automatically
 * discovered by Laravel and used in controllers, views, and middleware.
 * 
 * This policy ensures:
 * - Users can only view their own notes
 * - Users can only edit their own notes  
 * - Users can only delete their own notes
 * 
 * The policy is used with the `authorize()` method in controllers:
 * - $this->authorize('view', $note)
 * - $this->authorize('update', $note)
 * - $this->authorize('delete', $note)
 * 
 * @package App\Policies
 * @author Your Name
 * @version 1.0.0
 */

namespace App\Policies;

use App\Models\Note;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class NotePolicy
{
    /**
     * Use Laravel's HandlesAuthorization trait for policy authorization.
     * Provides helper methods for authorization responses.
     * 
     * Optional: If using this trait, uncomment:
     * use HandlesAuthorization;
     */
    // use HandlesAuthorization;

    /**
     * Determine if the user can view a specific note.
     * 
     * Checks if the authenticated user is the owner of the note.
     * Returns true if user owns the note, false otherwise.
     * 
     * Usage in Controller:
     * ```php
     * public function show(Note $note)
     * {
     *     $this->authorize('view', $note);
     *     return view('notes.show', compact('note'));
     * }
     * ```
     * 
     * Usage in View:
     * ```php
     * @can('view', $note)
     *     <a href="{{ route('notes.show', $note) }}">View Note</a>
     * @endcan
     * ```
     * 
     * Usage with Middleware:
     * ```php
     * Route::get('/notes/{note}', function (Note $note) {
     *     return view('notes.show', compact('note'));
     * })->middleware('can:view,note');
     * ```
     * 
     * Security Principle: The note ID is the foreign key to the user.
     * Comparing user IDs is a simple and effective ownership check.
     * 
     * @param User $user The authenticated user
     * @param Note $note The note being viewed
     * @return bool True if user owns the note, false otherwise
     */
    public function view(User $user, Note $note): bool
    {
        return $user->id === $note->user_id;
    }

    /**
     * Determine if the user can update a specific note.
     * 
     * Checks if the authenticated user is the owner of the note.
     * This authorization is used before showing the edit form
     * and before processing update requests.
     * 
     * Usage in Controller:
     * ```php
     * public function update(Request $request, Note $note)
     * {
     *     $this->authorize('update', $note);
     *     // ... update logic
     * }
     * 
     * public function edit(Note $note)
     * {
     *     $this->authorize('update', $note);
     *     return view('notes.edit', compact('note'));
     * }
     * ```
     * 
     * Usage in View:
     * ```php
     * @can('update', $note)
     *     <a href="{{ route('notes.edit', $note) }}">Edit Note</a>
     * @endcan
     * ```
     * 
     * Security Note: This prevents users from modifying the 'user_id'
     * field even if they could somehow access the update form.
     * 
     * @param User $user The authenticated user
     * @param Note $note The note being updated
     * @return bool True if user owns the note, false otherwise
     */
    public function update(User $user, Note $note): bool
    {
        return $user->id === $note->user_id;
    }

    /**
     * Determine if the user can delete a specific note.
     * 
     * Checks if the authenticated user is the owner of the note.
     * This authorization is used before deleting a note.
     * 
     * Usage in Controller:
     * ```php
     * public function destroy(Note $note)
     * {
     *     $this->authorize('delete', $note);
     *     $note->delete();
     *     return redirect()->route('notes.index');
     * }
     * ```
     * 
     * Usage in View:
     * ```php
     * @can('delete', $note)
     *     <form action="{{ route('notes.destroy', $note) }}" method="POST">
     *         @csrf
     *         @method('DELETE')
     *         <button type="submit">Delete Note</button>
     *     </form>
     * @endcan
     * ```
     * 
     * Security Note: Always authorize delete operations even if the
     * delete button is hidden. Users could still make DELETE requests.
     * 
     * @param User $user The authenticated user
     * @param Note $note The note being deleted
     * @return bool True if user owns the note, false otherwise
     */
    public function delete(User $user, Note $note): bool
    {
        return $user->id === $note->user_id;
    }
}