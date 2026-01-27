<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserStatusEnum;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;
use function Pest\Laravel\get;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens, HasRoles;

    protected $guard_name = 'web';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'status',
        'is_active',
        'gender',
        'birthday',
        'level_id',
        'fcm_token',
        'locale',
        'image',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function lastUserLevel(): HasOne
    {
        return $this->hasOne(UserLevel::class)->latestOfMany();
    }


    public function currentLevel()
    {
        return $this->levels->last();
    }

    public function levels()
    {
        return $this->belongsToMany(Level::class, 'user_levels')
            ->withTimestamps();
    }

    public function informations(): HasMany
    {
        return $this->hasMany(Information::class)->orderBy('created_at', 'desc');
    }

    public function information(): HasOne
    {
        return $this->hasOne(Information::class)->latestOfMany();
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class, 'receiver_id');
    }

    public function senderNotification(): HasMany
    {
        return $this->hasMany(Notification::class, 'sender_id');
    }

    public function points(): HasMany
    {
        return $this->hasMany(Point::class, 'subscriber_id');
    }

    public function getTotalPointsAttribute()
    {
        return $this->points()->sum('points');
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'user_id');
    }

    public function subscription(): HasOne
    {
        return $this->hasOne(Subscription::class)->latest();
    }

    public function coachSubscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'coach_id');
    }

    public function doctorSubscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'doctor_id');
    }

    public function dietitianSubscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'dietitian_id');
    }

    public function psychologistSubscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'psychologist_id');
    }

    public function mealPlans()
    {
        return $this->belongsToMany(MealPlan::class, 'user_meal_plan')
            ->withPivot(['created_at', 'updated_at']);;
    }

    public function exercisePlans()
    {
        return $this->belongsToMany(ExercisePlan::class, 'user_exercise_plan');
    }

    public function consultation(): HasMany
    {
        return $this->hasMany(Consultation::class, 'user_id');
    }

    public function doctorConsultation(): HasMany
    {
        return $this->hasMany(Consultation::class, 'doctor_id');
    }

    public function psychologistConsultation(): HasMany
    {
        return $this->hasMany(Consultation::class, 'psychologist_id');
    }

    public function scopeSearch($query, $value)
    {
        return $query->where('name', 'like', "%{$value}%")
            ->orWhere('email', 'like', "%{$value}%")
            ->orWhere('phone', 'like', "%{$value}%");
    }

    public function scopeRole($query, $role)
    {
        return $query->whereHas('roles', function ($q) use ($role) {
            $q->where('name', $role);
        });
    }

    public function scopeEmployeeId($query, $id)
    {
        return $query->whereHas('subscriptions', function ($q) use ($id) {
            $q->where('coach_id', $id)
                ->orWhere('dietitian_id', $id)
                ->orWhere('doctor_id', $id)
                ->orWhere('psychologist_id', $id);
        });
    }

    public function report(): HasOne
    {
        return $this->hasOne(Report::class, 'user_id');
    }

    public function codes()
    {
        return $this->belongsToMany(Code::class)
            ->using(CodeUser::class)
            ->withTimestamps()
            ->withPivot('status');
    }

    public function status(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                $code = $this->codes()->latest()->first();
                if ($code && Carbon::parse($code->pivot?->created_at)->addDays($code->validity_days)->isPast())
                    return UserStatusEnum::EXPIRED->value;
                return $value;
            }
        );
    }

}
