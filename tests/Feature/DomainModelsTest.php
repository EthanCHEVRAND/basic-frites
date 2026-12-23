<?php

namespace Tests\Feature;

use App\Models\Abonnement;
use App\Models\Activite;
use App\Models\Formule;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DomainModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_default_to_the_member_role_and_admin_check_is_explicit(): void
    {
        $member = User::factory()->create();
        $admin = new User;
        $admin->role = 'admin';

        $this->assertSame('adherent', $member->role);
        $this->assertFalse($member->isAdmin());
        $this->assertTrue($admin->isAdmin());
    }

    public function test_subscription_is_active_only_when_status_and_dates_are_current(): void
    {
        $subscription = new Abonnement([
            'date_debut' => today()->toDateString(),
            'date_fin' => today()->toDateString(),
        ]);
        $subscription->statut = 'actif';

        $this->assertTrue($subscription->estActif());

        $subscription->date_debut = today()->addDay()->toDateString();
        $this->assertFalse($subscription->estActif());

        $subscription->date_debut = today()->toDateString();
        $subscription->date_fin = today()->subDay()->toDateString();
        $this->assertFalse($subscription->estActif());

        $subscription->date_fin = today()->addDay()->toDateString();
        $subscription->statut = 'expire';
        $this->assertFalse($subscription->estActif());
    }

    public function test_relations_and_available_places_follow_persisted_records(): void
    {
        $user = User::factory()->create();
        $formule = Formule::create([
            'nom' => 'Mensuelle',
            'description' => null,
            'prix' => 25,
            'duree' => 30,
            'actif' => true,
        ]);
        $subscription = $user->abonnements()->create([
            'formule_id' => $formule->id,
            'date_debut' => today(),
            'date_fin' => today()->addDays(30),
        ]);

        $this->assertTrue($formule->abonnements->contains($subscription));
        $this->assertTrue($subscription->user->is($user));
        $this->assertTrue($subscription->formule->is($formule));

        $activity = Activite::create([
            'nom' => 'Yoga',
            'description' => null,
            'encadrant' => 'Camille',
            'date_heure' => now()->addDay(),
            'capacite' => 1,
        ]);

        $this->assertSame(1, $activity->placesDisponibles());

        $user->reservations()->create([
            'activite_id' => $activity->id,
            'date_reservation' => now(),
        ]);

        $secondUser = User::factory()->create();
        $secondUser->reservations()->create([
            'activite_id' => $activity->id,
            'date_reservation' => now(),
        ]);

        $this->assertSame(0, $activity->fresh()->placesDisponibles());
        $this->assertTrue($activity->reservations()->first()->user->is($user));
    }

    public function test_a_user_cannot_reserve_the_same_activity_twice(): void
    {
        $user = User::factory()->create();
        $activity = Activite::create([
            'nom' => 'Yoga',
            'description' => null,
            'encadrant' => 'Camille',
            'date_heure' => now()->addDay(),
            'capacite' => 10,
        ]);

        $user->reservations()->create([
            'activite_id' => $activity->id,
            'date_reservation' => now(),
        ]);

        $this->expectException(QueryException::class);

        $user->reservations()->create([
            'activite_id' => $activity->id,
            'date_reservation' => now(),
        ]);
    }
}
