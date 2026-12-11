<?php

namespace Tests\Feature;

use App\Filament\Resources\JadwalKuliahResource\Pages\CreateJadwalKuliah;
use App\Filament\Resources\MahasiswaResource\Pages\CreateMahasiswa;
use App\Filament\Resources\MahasiswaResource\Pages\EditMahasiswa;
use App\Models\JadwalKuliah;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use App\Models\RuangKelas;
use App\Models\TahunAkademik;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class SimawaSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_landing_page_renders(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('SIMAWA')
            ->assertSee('Masuk');
    }

    public function test_admin_can_login_via_landing_page(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $this->post('/login', [
            'username' => 'admin',
            'password' => 'Admin123!',
        ])->assertRedirect(route('filament.admin.pages.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_student_can_login_with_nim_and_open_pages(): void
    {
        $user = User::where('username', '2026010001')->firstOrFail();

        $this->post('/login', [
            'username' => '2026010001',
            'password' => 'Mahasiswa123!',
        ])->assertRedirect(route('mahasiswa.dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->get(route('mahasiswa.dashboard'))->assertOk()->assertSee('Ayu Lestari');
        $this->get(route('mahasiswa.krs'))->assertOk()->assertSee('Kartu Rencana Studi');
        $this->get(route('mahasiswa.jadwal'))->assertOk()->assertSee('Jadwal Kuliah');
    }

    public function test_student_can_save_krs(): void
    {
        $mahasiswa = Mahasiswa::where('nim', '2026010001')->firstOrFail();
        $year = TahunAkademik::where('is_active', true)->firstOrFail();

        $scheduleIds = JadwalKuliah::query()
            ->where('tahun_akademik_id', $year->id)
            ->whereHas('mataKuliah', fn ($query) => $query->where('program_studi_id', $mahasiswa->program_studi_id))
            ->orderBy('id')
            ->take(2)
            ->pluck('id')
            ->all();

        $this->actingAs($mahasiswa->user)
            ->post(route('mahasiswa.krs.store'), ['jadwal_ids' => $scheduleIds])
            ->assertRedirect(route('mahasiswa.krs'))
            ->assertSessionHas('success');

        $krs = Krs::query()
            ->where('mahasiswa_id', $mahasiswa->id)
            ->where('tahun_akademik_id', $year->id)
            ->firstOrFail();

        $this->assertSame(2, $krs->details()->count());
        $this->assertSame(6, $krs->total_sks);
    }

    public function test_student_can_preview_and_download_krs_pdf(): void
    {
        $mahasiswa = Mahasiswa::where('nim', '2026010002')->firstOrFail();

        $this->actingAs($mahasiswa->user)
            ->get(route('mahasiswa.krs.cetak'))
            ->assertOk()
            ->assertSee('Kartu Rencana Studi');

        $response = $this->actingAs($mahasiswa->user)
            ->get(route('mahasiswa.krs.cetak', ['download' => 1]));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
    }

    public function test_admin_can_open_filament_pages(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $krs = Krs::query()->firstOrFail();

        $this->get('/admin/login')->assertOk();

        $this->actingAs($admin);

        foreach ([
            '/admin',
            '/admin/program-studis',
            '/admin/mahasiswas',
            '/admin/mahasiswas/create',
            '/admin/dosens',
            '/admin/mata-kuliahs',
            '/admin/ruang-kelas',
            '/admin/tahun-akademiks',
            '/admin/jadwal-kuliahs',
            '/admin/jadwal-kuliahs/create',
            '/admin/krs',
            "/admin/krs/{$krs->id}",
        ] as $path) {
            $this->get($path)->assertOk();
        }

        $this->get(route('admin.krs.cetak', $krs))->assertOk()->assertSee('Kartu Rencana Studi');
    }

    public function test_admin_can_create_mahasiswa_account_through_filament(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $prodi = ProgramStudi::query()->firstOrFail();

        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(CreateMahasiswa::class)
            ->fillForm([
                'name' => 'Mahasiswa Baru',
                'username' => '2026999999',
                'email' => 'mahasiswa.baru@student.werkudara.ac.id',
                'password' => 'Rahasia123!',
                'nim' => '2026999999',
                'program_studi_id' => $prodi->id,
                'angkatan' => 2026,
                'semester_aktif' => 1,
                'total_sks_kumulatif' => 0,
                'status' => 'aktif',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $user = User::where('username', '2026999999')->firstOrFail();

        $this->assertSame(User::ROLE_MAHASISWA, $user->role);
        $this->assertTrue(Hash::check('Rahasia123!', $user->password));
        $this->assertDatabaseHas('mahasiswas', [
            'user_id' => $user->id,
            'nim' => '2026999999',
            'program_studi_id' => $prodi->id,
        ]);
    }

    public function test_admin_can_edit_mahasiswa_without_resetting_password(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $mahasiswa = Mahasiswa::where('nim', '2026010001')->firstOrFail();
        $originalPassword = $mahasiswa->user->password;

        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(EditMahasiswa::class, ['record' => $mahasiswa->getRouteKey()])
            ->assertFormSet([
                'name' => $mahasiswa->user->name,
                'username' => $mahasiswa->user->username,
                'email' => $mahasiswa->user->email,
            ])
            ->fillForm([
                'name' => 'Ayu Lestari Pertiwi',
                'email' => 'ayu.pertiwi@student.werkudara.ac.id',
                'semester_aktif' => 2,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $mahasiswa->refresh();

        $this->assertSame('Ayu Lestari Pertiwi', $mahasiswa->user->name);
        $this->assertSame('ayu.pertiwi@student.werkudara.ac.id', $mahasiswa->user->email);
        $this->assertSame(2, $mahasiswa->semester_aktif);
        $this->assertSame($originalPassword, $mahasiswa->user->password);
    }

    public function test_filament_rejects_conflicting_schedule(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $existing = JadwalKuliah::query()->firstOrFail();
        $otherRoom = RuangKelas::whereKeyNot($existing->ruang_kelas_id)->firstOrFail();
        $otherCourse = MataKuliah::whereKeyNot($existing->mata_kuliah_id)->firstOrFail();
        $scheduleCount = JadwalKuliah::count();

        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(CreateJadwalKuliah::class)
            ->fillForm([
                'tahun_akademik_id' => $existing->tahun_akademik_id,
                'mata_kuliah_id' => $otherCourse->id,
                'dosen_id' => $existing->dosen_id,
                'ruang_kelas_id' => $otherRoom->id,
                'hari' => $existing->hari,
                'jam_mulai' => substr($existing->jam_mulai, 0, 5),
                'jam_selesai' => substr($existing->jam_selesai, 0, 5),
            ])
            ->call('create')
            ->assertHasFormErrors(['dosen_id']);

        $this->assertSame($scheduleCount, JadwalKuliah::count());
    }
}
