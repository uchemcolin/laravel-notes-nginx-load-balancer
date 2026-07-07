<?php

/**
 * User Model
 * 
 * Represents an application user with authentication capabilities.
 * Handles user authentication, authorization, and relationships with
 * other models like Notes. Extends Laravel's Authenticatable base class
 * to provide built-in authentication features.
 * 
 * @package App\Models
 * @author Your Name
 * @version 1.0.0
 * 
 * @property int $id The unique identifier for the user
 * @property string $name The user's full name
 * @property string $email The user's email address (unique)
 * @property \Carbon\Carbon|null $email_verified_at When the email was verified
 * @property string $password The hashed password
 * @property string|null $remember_token Token for "remember me" functionality
 * @property \Carbon\Carbon $created_at When the user was created
 * @property \Carbon\Carbon $updated_at When the user was last updated
 * 
 * @property-read \Illuminate\Database\Eloquent\Collection|Note[] $notes The user's notes
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection|\Illuminate\Notifications\DatabaseNotification[] $notifications
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    /**
     * Use traits for common functionality
     * 
     * - HasFactory: Enables model factory for testing/seed data generation
     * - Notifiable: Adds notification capabilities (email, database, etc.)
     */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     * 
     * These fields can be set via the create() or update() methods.
     * This is a security measure to prevent mass-assignment vulnerabilities.
     * 
     * Security Note: Only include fields that should be user-editable.
     * Never include sensitive fields like 'id', 'email_verified_at', or 'password'
     * if you don't want them to be mass assignable (though password is excluded here).
     * 
     * @var array<int, string>
     */
    protected $fillable = [
        'name',      // User's display name
        'email',     // User's email address (used for login)
        'password',  // User's password (will be hashed before storage)
    ];

    /**
     * The attributes that should be hidden for serialization.
     * 
     * These fields will be excluded when the model is converted to
     * array or JSON. This is especially important for API responses
     * to prevent sensitive data exposure.
     * 
     * Security Note: Always hide password and remember_token to prevent
     * accidental exposure in API responses or JSON output.
     * 
     * @var array<int, string>
     */
    protected $hidden = [
        'password',        // Hashed password - never expose
        'remember_token',  // Remember me token - used for authentication
    ];

    /**
     * Get the attributes that should be cast.
     * 
     * Defines automatic type casting for model attributes when accessed.
     * This ensures consistent data types throughout the application.
     * 
     * Cast Types:
     * - 'email_verified_at' => 'datetime': Converts to Carbon instance
     *   Enables date manipulation: $user->email_verified_at->diffForHumans()
     * 
     * - 'password' => 'hashed': Automatically hashes password when set
     *   Laravel will use bcrypt() to hash the password before storing
     *   Example: $user->password = 'plain-text' // automatically hashed
     * 
     * @return array<string, string> Key-value pairs of attribute => cast type
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime', // Carbon/DateTime instance
            'password' => 'hashed',            // Automatically hash when set
        ];
    }

    /**
     * Get the notes associated with this user.
     * 
     * Defines the one-to-many relationship between User and Note models.
     * A user can have multiple notes, and this relationship allows us to
     * easily access and manage a user's notes.
     * 
     * Relationship Type: HasMany (One-to-Many)
     * 
     * Database:
     * - Foreign Key: user_id in the notes table
     * - Local Key: id in the users table
     * 
     * Usage Examples:
     * ```php
     * // Get all notes for a user
     * $user = User::find(1);
     * $allNotes = $user->notes;          // Collection of Note models
     * $latestNotes = $user->notes()->latest()->get();
     * 
     * // Create a new note for this user
     * $note = $user->notes()->create([
     *     'title' => 'My Note',
     *     'body' => 'Content here'
     * ]);
     * 
     * // Eager load to avoid N+1 queries
     * $users = User::with('notes')->get();
     * 
     * // Count notes
     * $noteCount = $user->notes()->count();
     * ```
     * 
     * @return HasMany The relationship instance
     */
    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }
}