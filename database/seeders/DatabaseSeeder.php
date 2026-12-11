<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\JadwalKuliah;
use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\ProgramStudi;
use App\Models\RuangKelas;
use App\Models\TahunAkademik;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $this->seedUsers();
            $this->seedMasterData();
            $this->seedJadwal();
            $this->seedKrs();
        });
    }

    private function seedUsers(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator SIMAWA',
                'email' => 'admin@werkudara.ac.id',
                'password' => 'Admin123!',
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ],
        );
    }

    private function seedMasterData(): void
    {
        $programs = [
            'TI' => ['kode_prodi' => '55201', 'nama_prodi' => 'S1 Informatika', 'jenjang' => 'S1'],
            'SI' => ['kode_prodi' => '57201', 'nama_prodi' => 'S1 Sistem Informasi', 'jenjang' => 'S1'],
            'MN' => ['kode_prodi' => '61201', 'nama_prodi' => 'S1 Manajemen', 'jenjang' => 'S1'],
        ];

        foreach ($programs as $program) {
            ProgramStudi::updateOrCreate(['kode_prodi' => $program['kode_prodi']], $program + ['is_active' => true]);
        }

        $prodi = collect($programs)->mapWithKeys(
            fn (array $program, string $shortCode): array => [
                $shortCode => ProgramStudi::where('kode_prodi', $program['kode_prodi'])->value('id'),
            ],
        );

        $dosens = [
            ['program_studi_id' => $prodi['TI'], 'nidn' => '0011018501', 'nama_dosen' => 'Dr. Bagus Pratama, M.Kom.', 'email' => 'bagus.pratama@werkudara.ac.id'],
            ['program_studi_id' => $prodi['TI'], 'nidn' => '0022028702', 'nama_dosen' => 'Rina Kusuma, S.Kom., M.T.', 'email' => 'rina.kusuma@werkudara.ac.id'],
            ['program_studi_id' => $prodi['SI'], 'nidn' => '0033038803', 'nama_dosen' => 'Andi Wijaya, S.Kom., M.M.', 'email' => 'andi.wijaya@werkudara.ac.id'],
            ['program_studi_id' => $prodi['MN'], 'nidn' => '0044048904', 'nama_dosen' => 'Dr. Siti Rahma, S.E., M.M.', 'email' => 'siti.rahma@werkudara.ac.id'],
            ['program_studi_id' => $prodi['MN'], 'nidn' => '0055059005', 'nama_dosen' => 'Hendra Gunawan, S.E., M.B.A.', 'email' => 'hendra.gunawan@werkudara.ac.id'],
        ];

        foreach ($dosens as $dosen) {
            Dosen::updateOrCreate(['nidn' => $dosen['nidn']], $dosen + ['is_active' => true]);
        }

        $courses = [
            ['program_studi_id' => $prodi['TI'], 'kode_mata_kuliah' => 'IF101', 'nama_mata_kuliah' => 'Algoritma dan Pemrograman', 'sks' => 3, 'semester_rekomendasi' => 1],
            ['program_studi_id' => $prodi['TI'], 'kode_mata_kuliah' => 'IF102', 'nama_mata_kuliah' => 'Basis Data', 'sks' => 3, 'semester_rekomendasi' => 3],
            ['program_studi_id' => $prodi['TI'], 'kode_mata_kuliah' => 'IF103', 'nama_mata_kuliah' => 'Pemrograman Web', 'sks' => 3, 'semester_rekomendasi' => 4],
            ['program_studi_id' => $prodi['TI'], 'kode_mata_kuliah' => 'IF104', 'nama_mata_kuliah' => 'Jaringan Komputer', 'sks' => 3, 'semester_rekomendasi' => 4],
            ['program_studi_id' => $prodi['TI'], 'kode_mata_kuliah' => 'IF105', 'nama_mata_kuliah' => 'Kecerdasan Buatan', 'sks' => 3, 'semester_rekomendasi' => 5],
            ['program_studi_id' => $prodi['SI'], 'kode_mata_kuliah' => 'SI101', 'nama_mata_kuliah' => 'Pengantar Sistem Informasi', 'sks' => 3, 'semester_rekomendasi' => 1],
            ['program_studi_id' => $prodi['SI'], 'kode_mata_kuliah' => 'SI102', 'nama_mata_kuliah' => 'Analisis dan Perancangan Sistem', 'sks' => 3, 'semester_rekomendasi' => 3],
            ['program_studi_id' => $prodi['SI'], 'kode_mata_kuliah' => 'SI103', 'nama_mata_kuliah' => 'Sistem Enterprise', 'sks' => 3, 'semester_rekomendasi' => 5],
            ['program_studi_id' => $prodi['SI'], 'kode_mata_kuliah' => 'SI104', 'nama_mata_kuliah' => 'Manajemen Proyek TI', 'sks' => 3, 'semester_rekomendasi' => 5],
            ['program_studi_id' => $prodi['SI'], 'kode_mata_kuliah' => 'SI105', 'nama_mata_kuliah' => 'Business Intelligence', 'sks' => 3, 'semester_rekomendasi' => 5],
            ['program_studi_id' => $prodi['MN'], 'kode_mata_kuliah' => 'MN101', 'nama_mata_kuliah' => 'Pengantar Manajemen', 'sks' => 3, 'semester_rekomendasi' => 1],
            ['program_studi_id' => $prodi['MN'], 'kode_mata_kuliah' => 'MN102', 'nama_mata_kuliah' => 'Akuntansi Manajemen', 'sks' => 3, 'semester_rekomendasi' => 3],
            ['program_studi_id' => $prodi['MN'], 'kode_mata_kuliah' => 'MN103', 'nama_mata_kuliah' => 'Manajemen Pemasaran', 'sks' => 3, 'semester_rekomendasi' => 4],
            ['program_studi_id' => $prodi['MN'], 'kode_mata_kuliah' => 'MN104', 'nama_mata_kuliah' => 'Manajemen Sumber Daya Manusia', 'sks' => 3, 'semester_rekomendasi' => 5],
            ['program_studi_id' => $prodi['MN'], 'kode_mata_kuliah' => 'MN105', 'nama_mata_kuliah' => 'Kewirausahaan', 'sks' => 2, 'semester_rekomendasi' => 6],
        ];

        foreach ($courses as $course) {
            MataKuliah::updateOrCreate(
                ['kode_mata_kuliah' => $course['kode_mata_kuliah']],
                $course + ['is_active' => true],
            );
        }

        $rooms = [
            ['kode_ruang' => 'R101', 'nama_ruang' => 'Gedung A - Ruang 101', 'kapasitas' => 40],
            ['kode_ruang' => 'R102', 'nama_ruang' => 'Gedung A - Ruang 102', 'kapasitas' => 40],
            ['kode_ruang' => 'R201', 'nama_ruang' => 'Gedung B - Ruang 201', 'kapasitas' => 30],
            ['kode_ruang' => 'LAB1', 'nama_ruang' => 'Laboratorium Komputer 1', 'kapasitas' => 35],
            ['kode_ruang' => 'LAB2', 'nama_ruang' => 'Laboratorium Komputer 2', 'kapasitas' => 35],
        ];

        foreach ($rooms as $room) {
            RuangKelas::updateOrCreate(['kode_ruang' => $room['kode_ruang']], $room + ['is_active' => true]);
        }

        TahunAkademik::query()->update(['is_active' => false]);
        TahunAkademik::updateOrCreate(
            ['tahun_akademik' => '2026/2027', 'semester' => 'Ganjil'],
            ['is_active' => true, 'batas_sks' => 24],
        );
        TahunAkademik::updateOrCreate(
            ['tahun_akademik' => '2025/2026', 'semester' => 'Genap'],
            ['is_active' => false, 'batas_sks' => 24],
        );

        $students = [
            ['nim' => '2026010001', 'name' => 'Ayu Lestari', 'prodi' => 'TI', 'semester' => 1, 'sks' => 0],
            ['nim' => '2026010002', 'name' => 'Bima Saputra', 'prodi' => 'TI', 'semester' => 3, 'sks' => 42],
            ['nim' => '2026010003', 'name' => 'Citra Maharani', 'prodi' => 'SI', 'semester' => 3, 'sks' => 39],
            ['nim' => '2026010004', 'name' => 'Dimas Anggara', 'prodi' => 'MN', 'semester' => 3, 'sks' => 40],
            ['nim' => '2026010005', 'name' => 'Eka Putri Nabila', 'prodi' => 'TI', 'semester' => 5, 'sks' => 72],
            ['nim' => '2026010006', 'name' => 'Fajar Nugroho', 'prodi' => 'SI', 'semester' => 5, 'sks' => 75],
            ['nim' => '2026010007', 'name' => 'Gita Puspita', 'prodi' => 'MN', 'semester' => 5, 'sks' => 70],
            ['nim' => '2026010008', 'name' => 'Hafiz Ramadhan', 'prodi' => 'TI', 'semester' => 7, 'sks' => 105],
            ['nim' => '2026010009', 'name' => 'Intan Permata Sari', 'prodi' => 'SI', 'semester' => 7, 'sks' => 108],
            ['nim' => '2026010010', 'name' => 'Joko Susilo', 'prodi' => 'MN', 'semester' => 7, 'sks' => 102],
        ];

        foreach ($students as $index => $student) {
            $user = User::updateOrCreate(
                ['username' => $student['nim']],
                [
                    'name' => $student['name'],
                    'email' => strtolower($student['nim']).'@student.werkudara.ac.id',
                    'password' => 'Mahasiswa123!',
                    'role' => User::ROLE_MAHASISWA,
                    'email_verified_at' => now(),
                ],
            );

            Mahasiswa::updateOrCreate(
                ['nim' => $student['nim']],
                [
                    'user_id' => $user->id,
                    'program_studi_id' => $prodi[$student['prodi']],
                    'angkatan' => 2026 - intdiv($index, 10),
                    'semester_aktif' => $student['semester'],
                    'total_sks_kumulatif' => $student['sks'],
                    'status' => 'aktif',
                ],
            );
        }
    }

    private function seedJadwal(): void
    {
        $year = TahunAkademik::where('is_active', true)->firstOrFail();
        $rooms = RuangKelas::pluck('id', 'kode_ruang');
        $dosens = Dosen::pluck('id', 'nidn');
        $courses = MataKuliah::pluck('id', 'kode_mata_kuliah');

        $schedules = [
            ['kode' => 'IF101', 'nidn' => '0011018501', 'ruang' => 'R101', 'hari' => 'Senin', 'mulai' => '08:00', 'selesai' => '10:30'],
            ['kode' => 'IF102', 'nidn' => '0022028702', 'ruang' => 'LAB1', 'hari' => 'Selasa', 'mulai' => '08:00', 'selesai' => '10:30'],
            ['kode' => 'IF103', 'nidn' => '0011018501', 'ruang' => 'LAB2', 'hari' => 'Rabu', 'mulai' => '13:00', 'selesai' => '15:30'],
            ['kode' => 'IF104', 'nidn' => '0022028702', 'ruang' => 'R102', 'hari' => 'Kamis', 'mulai' => '08:00', 'selesai' => '10:30'],
            ['kode' => 'IF105', 'nidn' => '0011018501', 'ruang' => 'LAB1', 'hari' => 'Jumat', 'mulai' => '08:00', 'selesai' => '10:30'],
            ['kode' => 'SI101', 'nidn' => '0033038803', 'ruang' => 'R201', 'hari' => 'Senin', 'mulai' => '10:45', 'selesai' => '13:15'],
            ['kode' => 'SI102', 'nidn' => '0033038803', 'ruang' => 'LAB1', 'hari' => 'Selasa', 'mulai' => '10:45', 'selesai' => '13:15'],
            ['kode' => 'SI103', 'nidn' => '0033038803', 'ruang' => 'R201', 'hari' => 'Rabu', 'mulai' => '15:45', 'selesai' => '18:15'],
            ['kode' => 'SI104', 'nidn' => '0033038803', 'ruang' => 'R102', 'hari' => 'Kamis', 'mulai' => '10:45', 'selesai' => '13:15'],
            ['kode' => 'SI105', 'nidn' => '0033038803', 'ruang' => 'LAB2', 'hari' => 'Jumat', 'mulai' => '10:45', 'selesai' => '13:15'],
            ['kode' => 'MN101', 'nidn' => '0044048904', 'ruang' => 'R101', 'hari' => 'Senin', 'mulai' => '13:30', 'selesai' => '16:00'],
            ['kode' => 'MN102', 'nidn' => '0044048904', 'ruang' => 'R102', 'hari' => 'Selasa', 'mulai' => '13:30', 'selesai' => '16:00'],
            ['kode' => 'MN103', 'nidn' => '0055059005', 'ruang' => 'R201', 'hari' => 'Rabu', 'mulai' => '08:00', 'selesai' => '10:30'],
            ['kode' => 'MN104', 'nidn' => '0055059005', 'ruang' => 'R101', 'hari' => 'Kamis', 'mulai' => '13:30', 'selesai' => '16:00'],
            ['kode' => 'MN105', 'nidn' => '0044048904', 'ruang' => 'R102', 'hari' => 'Jumat', 'mulai' => '13:30', 'selesai' => '15:10'],
        ];

        foreach ($schedules as $schedule) {
            JadwalKuliah::updateOrCreate(
                [
                    'mata_kuliah_id' => $courses[$schedule['kode']],
                    'tahun_akademik_id' => $year->id,
                ],
                [
                    'dosen_id' => $dosens[$schedule['nidn']],
                    'ruang_kelas_id' => $rooms[$schedule['ruang']],
                    'hari' => $schedule['hari'],
                    'jam_mulai' => $schedule['mulai'],
                    'jam_selesai' => $schedule['selesai'],
                ],
            );
        }
    }

    private function seedKrs(): void
    {
        $year = TahunAkademik::where('is_active', true)->firstOrFail();
        $seededStudents = Mahasiswa::whereIn('nim', ['2026010002', '2026010003', '2026010004'])->get();

        foreach ($seededStudents as $student) {
            $schedules = JadwalKuliah::query()
                ->where('tahun_akademik_id', $year->id)
                ->whereHas('mataKuliah', fn ($query) => $query->where('program_studi_id', $student->program_studi_id))
                ->with('mataKuliah')
                ->orderBy('hari')
                ->orderBy('jam_mulai')
                ->limit(3)
                ->get();

            $krs = Krs::updateOrCreate(
                ['mahasiswa_id' => $student->id, 'tahun_akademik_id' => $year->id],
                ['total_sks' => $schedules->sum(fn (JadwalKuliah $schedule) => $schedule->mataKuliah->sks)],
            );

            $krs->details()->delete();
            $krs->details()->createMany(
                $schedules->map(fn (JadwalKuliah $schedule) => ['jadwal_kuliah_id' => $schedule->id])->all(),
            );
        }
    }
}
