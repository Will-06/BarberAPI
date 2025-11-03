<?php

namespace App\Providers;

use App\Models\Appointment;
use App\Models\FavoriteList;
use App\Models\Haircut;
use App\Models\Notification;
use App\Models\Review;
use App\Models\Schedule;
use App\Policies\AppointmentPolicy;
use App\Policies\FavoriteListPolicy;
use App\Policies\HaircutPolicy;
use App\Policies\NotificationPolicy;
use App\Policies\ReviewPolicy;
use App\Policies\SchedulePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Haircut::class => HaircutPolicy::class,
        FavoriteList::class => FavoriteListPolicy::class,
        Review::class => ReviewPolicy::class,
        Appointment::class => AppointmentPolicy::class,
        Schedule::class => SchedulePolicy::class,
        Notification::class => NotificationPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}