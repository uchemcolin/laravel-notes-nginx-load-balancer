<?php

/**
 * Note Model
 * 
 * Represents a note entity in the application. Each note belongs to a user
 * and contains a title and body content. This model handles all database
 * interactions for notes and defines the relationship with the User model.
 * 
 * @package App\Models
 * @author Your Name
 * @version 1.0.0
 * 
 * @property int $id The unique identifier for the note
 * @property int $user_id The ID of the user who owns this note
 * @property string $title The title of the note (max 255 characters)
 * @property string $body The content/body of the note
 * @property \Carbon\Carbon $created_at Timestamp when the note was created
 * @property \Carbon\Carbon $updated_at Timestamp when the note was last updated
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Note extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * 
     * These fields can be filled using the create() or update() methods
     * with an array of data. This provides protection against mass-assignment
     * vulnerabilities by explicitly defining which attributes can be set.
     * 
     * Security Note: Only include attributes that should be user-editable.
     * Never include sensitive fields like 'id' or 'created_at' here.
     * 
     * @var array<int, string> List of fillable attribute names
     */
    protected $fillable = [
        'user_id',   // Foreign key linking to the User model
        'title',     // Note title (required, max 255 characters)
        'body'       // Note content/body (required, no length limit)
    ];

    /**
     * Get the user that owns this note.
     * 
     * Defines the inverse one-to-many relationship between Note and User.
     * This method allows us to access the user who created the note via
     * the relationship: $note->user
     * 
     * Example Usage:
     * ```php
     * $note = Note::find(1);
     * $user = $note->user; // Returns the User instance
     * $userName = $note->user->name; // Access user's name
     * ```
     * 
     * Relationship Type: BelongsTo (Inverse of HasMany)
     * 
     * Database:
     * - Foreign Key: user_id (in notes table)
     * - Referenced Key: id (in users table)
     * 
     * @return BelongsTo The relationship instance
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}