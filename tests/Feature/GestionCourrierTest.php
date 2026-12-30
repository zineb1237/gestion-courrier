<?php

namespace Tests\Feature;

use App\Models\Courrier;
use App\Models\Division;
use App\Models\TypeCourrier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GestionCourrierTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $agent;

    protected TypeCourrier $typeNote;

    protected Division $divisionRh;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create([
            'nom' => 'EL FARISSI',
            'prenom' => 'Zineb',
            'username' => 'admin',
            'email' => 'admin@wilaya.ma',
            'password' => Hash::make('admin1234'),
        ]);

        $this->agent = User::factory()->create([
            'nom' => 'BAIHA',
            'prenom' => 'Fatima Ezzahrae',
            'username' => 'agent',
            'email' => 'agent@wilaya.ma',
            'password' => Hash::make('agent1234'),
            'role' => 'agent',
        ]);

        $this->typeNote = TypeCourrier::create(['libelle' => 'Note']);
        $this->divisionRh = Division::create(['code' => 'RH', 'nom' => 'Ressources Humaines']);
    }

    public function test_admin_can_login_and_access_dashboard(): void
    {
        $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin1234',
            'role' => 'admin',
        ])->assertRedirect(route('dashboard'));

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Tableau de bord');
    }

    public function test_agent_is_redirected_to_depart_and_forbidden_from_admin_pages(): void
    {
        $this->post('/login', [
            'username' => 'agent',
            'password' => 'agent1234',
            'role' => 'agent',
        ])->assertRedirect(route('courriers.depart'));

        $this->get(route('courriers.depart'))->assertOk();
        $this->get(route('dashboard'))->assertForbidden();
        $this->get(route('users.index'))->assertForbidden();
    }

    public function test_login_fails_when_role_does_not_match_account(): void
    {
        $this->post('/login', [
            'username' => 'agent',
            'password' => 'agent1234',
            'role' => 'admin',
        ])->assertSessionHasErrors('role');

        $this->assertGuest();
    }

    public function test_courrier_crud_with_pdf_upload_and_download(): void
    {
        Storage::fake('local');
        $this->actingAs($this->agent);

        $pdf = UploadedFile::fake()->create('note-officielle.pdf', 120, 'application/pdf');

        // Create
        $this->post(route('courriers.store'), [
            'direction' => Courrier::DIRECTION_DEPART,
            'numero_courrier' => 'CD-2026-100',
            'date_courrier' => '2026-12-30',
            'type_courrier_id' => $this->typeNote->id,
            'division_id' => $this->divisionRh->id,
            'correspondant' => 'Ministère de l\'Intérieur',
            'objet' => 'Note de service test',
            'observation' => 'Test complet',
            'fichier' => $pdf,
        ])->assertRedirect(route('courriers.depart'));

        $courrier = Courrier::where('numero_courrier', 'CD-2026-100')->firstOrFail();
        $this->assertNotNull($courrier->fichier_path);
        Storage::disk('local')->assertExists($courrier->fichier_path);

        // Duplicate numero_courrier in same direction rejected
        $this->post(route('courriers.store'), [
            'direction' => Courrier::DIRECTION_DEPART,
            'numero_courrier' => 'CD-2026-100',
            'date_courrier' => '2026-12-30',
            'type_courrier_id' => $this->typeNote->id,
            'division_id' => $this->divisionRh->id,
            'correspondant' => 'Autre destinataire',
            'objet' => 'Doublon',
        ])->assertSessionHasErrors('numero_courrier');

        // Download
        $this->get(route('courriers.download', $courrier))->assertOk();

        // Update
        $this->put(route('courriers.update', $courrier), [
            'numero_courrier' => 'CD-2026-100',
            'date_courrier' => '2026-12-30',
            'type_courrier_id' => $this->typeNote->id,
            'division_id' => $this->divisionRh->id,
            'correspondant' => 'Ministère de l\'Intérieur',
            'objet' => 'Note de service modifiée',
            'observation' => 'Mis à jour',
        ])->assertRedirect(route('courriers.depart'));

        $this->assertSame('Note de service modifiée', $courrier->fresh()->objet);

        // Delete removes file and row
        $path = $courrier->fichier_path;
        $this->delete(route('courriers.destroy', $courrier))
            ->assertRedirect(route('courriers.depart'));

        $this->assertDatabaseMissing('courriers', ['id' => $courrier->id]);
        Storage::disk('local')->assertMissing($path);
    }

    public function test_quick_add_type_and_division(): void
    {
        $this->actingAs($this->agent);

        $this->post(route('types.store'), ['libelle' => 'Décision'])
            ->assertSessionHas('success');
        $this->assertDatabaseHas('type_courriers', ['libelle' => 'Décision']);

        $this->post(route('divisions.store'), ['code' => 'jur', 'nom' => 'Division Juridique'])
            ->assertSessionHas('success');
        $this->assertDatabaseHas('divisions', ['code' => 'JUR', 'nom' => 'Division Juridique']);
    }

    public function test_advanced_search_filters_courriers(): void
    {
        $this->actingAs($this->agent);

        Courrier::create([
            'direction' => Courrier::DIRECTION_DEPART,
            'numero_courrier' => 'CD-SEARCH-1',
            'date_courrier' => '2026-12-10',
            'type_courrier_id' => $this->typeNote->id,
            'division_id' => $this->divisionRh->id,
            'correspondant' => 'Commune de Laâyoune',
            'objet' => 'Coordination spéciale',
            'user_id' => $this->agent->id,
        ]);

        Courrier::create([
            'direction' => Courrier::DIRECTION_ARRIVEE,
            'numero_courrier' => 'CA-SEARCH-2',
            'numero_arrivee' => '55',
            'date_courrier' => '2026-12-20',
            'type_courrier_id' => $this->typeNote->id,
            'division_id' => $this->divisionRh->id,
            'correspondant' => 'Province de Tarfaya',
            'objet' => 'Demande urgente',
            'user_id' => $this->agent->id,
        ]);

        $this->get(route('courriers.search', ['direction' => 'arrivee', 'q' => 'Tarfa']))
            ->assertOk()
            ->assertSee('CA-SEARCH-2')
            ->assertDontSee('CD-SEARCH-1');
    }

    public function test_admin_user_management_crud_and_self_delete_protection(): void
    {
        $this->actingAs($this->admin);

        // Create user
        $this->post(route('users.store'), [
            'nom' => 'Alami',
            'prenom' => 'Sara',
            'username' => 'sara',
            'email' => 'sara@wilaya.ma',
            'password' => 'secret123',
            'role' => 'agent',
        ])->assertRedirect(route('users.index'));

        $user = User::where('username', 'sara')->firstOrFail();
        $this->assertSame('ALAMI', $user->nom);

        // Update user without changing password
        $this->put(route('users.update', $user), [
            'nom' => 'Alami',
            'prenom' => 'Sara',
            'username' => 'sara',
            'email' => 'sara@wilaya.ma',
            'password' => '',
            'role' => 'admin',
        ])->assertRedirect(route('users.index'));

        $this->assertSame('admin', $user->fresh()->role);

        // Cannot delete self
        $this->delete(route('users.destroy', $this->admin))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);

        // Can delete other user
        $this->delete(route('users.destroy', $user))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }
}
