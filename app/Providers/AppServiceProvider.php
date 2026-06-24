<?php

namespace App\Providers;

use App\Auth\InecodUserProvider;
use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Study;
use App\Models\Surgery;
use App\Models\User;
use App\Policies\AppointmentPolicy;
use App\Policies\DoctorPolicy;
use App\Policies\MedicalRecordPolicy;
use App\Policies\PatientPolicy;
use App\Policies\StudyPolicy;
use App\Policies\SurgeryPolicy;
use App\View\Composers\MenuComposer;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($rootUrl = config('app.url')) {
            URL::forceRootUrl($rootUrl);
        }

        Auth::provider('inecod', function ($app, array $config) {
            return new InecodUserProvider($config['model']);
        });

        Relation::enforceMorphMap([
            'Study' => Study::class,
        ]);

        Gate::policy(Patient::class, PatientPolicy::class);
        Gate::policy(Appointment::class, AppointmentPolicy::class);
        Gate::policy(MedicalRecord::class, MedicalRecordPolicy::class);
        Gate::policy(Study::class, StudyPolicy::class);
        Gate::policy(Surgery::class, SurgeryPolicy::class);
        Gate::policy(User::class, DoctorPolicy::class);

        View::composer('layouts.partials.sidebar', MenuComposer::class);
    }
}
