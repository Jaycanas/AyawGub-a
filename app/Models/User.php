<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'student_id',
        'department',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ===== TEACHER RELATIONSHIPS =====
    
    /**
     * Get all groups created by this teacher
     */
    public function groups()
{
    return $this->hasMany(Group::class, 'teacher_id');
}

    /**
     * Get all projects created by this teacher
     */
    public function projects()
{
    return $this->hasMany(Project::class, 'teacher_id');
}


    // ===== STUDENT RELATIONSHIPS =====
    
    /**
     * Get all groups this student belongs to
     */
    public function studentGroups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'group_student', 'student_id', 'group_id')
                    ->withTimestamps();
    }

    /**
     * Get all projects assigned to this student
     */
    public function assignedProjects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_student', 'student_id', 'project_id')
                    ->withPivot('assignment_status', 'score', 'feedback', 'submitted_at', 'graded_at')
                    ->withTimestamps();
    }

    /**
     * Get all submissions from this student
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(ProjectSubmission::class, 'student_id');
    }

    /**
     * Check if user is a teacher
     */
    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }

    /**
     * Check if user is a student
     */
    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    /**
     * Check if user is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
